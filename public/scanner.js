// scanner.ai.js
// Full Flood AI (client-side): uses coco-ssd for object detection + color-based water mask
// Works in real-time (frames every ~1500ms)

let video = null;
let overlay = null;
let ctx = null;
let model = null;
let running = false;

// Parameters (tweakable)
const ANALYZE_INTERVAL = 1400;      // ms between analyses
const ROI_PADDING = 0.08;           // fraction padding around center ROI
const WATER_HUE_MIN = 5;            // min hue (deg) for muddy/brown water
const WATER_HUE_MAX = 55;           // max hue (deg)
const WATER_SAT_MAX = 0.65;         // max saturation (0-1) — muddy water tends not too saturated
const WATER_VAL_MIN = 0.15;         // min value (brightness)
const DEPTH_RATIO_THRESHOLDS = {    // map water pixel ratio -> depth category
    shallow: 0.02,   // >=2% is shallow
    medium: 0.12,    // >=12% medium
    deep: 0.28       // >=28% deep
};

// Helper: convert RGB [0..255] to HSV {h,s,v} with h in [0,360], s,v in [0,1]
function rgbToHsv(r, g, b) {
    r /= 255; g /= 255; b /= 255;
    const max = Math.max(r,g,b), min = Math.min(r,g,b);
    let h, s, v = max;
    const d = max - min;
    s = max === 0 ? 0 : d / max;
    if (max === min) {
        h = 0; // achromatic
    } else {
        switch(max){
            case r: h = (g - b) / d + (g < b ? 6 : 0); break;
            case g: h = (b - r) / d + 2; break;
            case b: h = (r - g) / d + 4; break;
        }
        h *= 60;
    }
    return { h, s, v };
}

// Start camera
async function startScanner() {
    video = document.getElementById('camera');
    overlay = document.getElementById('overlay');
    ctx = overlay.getContext('2d');

    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" }, audio: false });
        video.srcObject = stream;
        await video.play();
        // adjust overlay size to video size
        overlay.width = video.videoWidth || 640;
        overlay.height = video.videoHeight || 480;
        runAI();
    } catch (err) {
        alert('Camera access denied or not available: ' + err.message);
    }
}

// Load coco-ssd model
async function loadModel() {
    updateScanInfo("Loading AI model...");
    model = await cocoSsd.load();
    updateScanInfo("AI model loaded. Point camera at scene.");
}

// Draw bounding box helper
function drawBox(x, y, w, h, label, score, color='red') {
    ctx.strokeStyle = color;
    ctx.lineWidth = 3;
    ctx.strokeRect(x, y, w, h);
    ctx.fillStyle = color;
    ctx.font = "16px Arial";
    const text = `${label} ${(score*100).toFixed(0)}%`;
    const textWidth = ctx.measureText(text).width + 8;
    ctx.fillRect(x, y - 22, textWidth, 22);
    ctx.fillStyle = 'white';
    ctx.fillText(text, x + 4, y - 6);
}

// Compute water mask percentage in an ROI
function computeWaterMaskRatio(imageData, roi) {
    const { data, width } = imageData;
    const x0 = Math.max(0, Math.floor(roi.x));
    const y0 = Math.max(0, Math.floor(roi.y));
    const x1 = Math.min(width, Math.floor(roi.x + roi.w));
    const y1 = Math.min(imageData.height, Math.floor(roi.y + roi.h));
    let waterCount = 0;
    let total = 0;

    for (let y = y0; y < y1; y += 2) { // step by 2 for speed
        for (let x = x0; x < x1; x += 2) {
            const idx = (y * width + x) * 4;
            const r = data[idx], g = data[idx+1], b = data[idx+2];
            const hsv = rgbToHsv(r,g,b);
            // Heuristic: muddy/brown water tends to be in low-sat, mid-hue range (reddish-yellow) or low brightness
            // We accept wide hue range to capture brown/gray/blue water
            const hue = hsv.h; const sat = hsv.s; const val = hsv.v;
            const isWaterHue = (hue >= WATER_HUE_MIN && hue <= WATER_HUE_MAX) || (hue > 200 && hue < 260); // also bluish range
            const isWater = (isWaterHue && sat <= WATER_SAT_MAX && val >= WATER_VAL_MIN) || (val < 0.45 && sat < 0.6); 
            total++;
            if (isWater) waterCount++;
        }
    }
    return waterCount / total;
}

// Make a human-readable depth category from ratio
function estimateDepthCategory(ratio) {
    if (ratio >= DEPTH_RATIO_THRESHOLDS.deep) return { category: 'Deep', value: 3 };
    if (ratio >= DEPTH_RATIO_THRESHOLDS.medium) return { category: 'Medium', value: 2 };
    if (ratio >= DEPTH_RATIO_THRESHOLDS.shallow) return { category: 'Shallow', value: 1 };
    return { category: 'None', value: 0 };
}

// Fuse results into danger score (0-100)
function computeDangerScore(depthValue, detectedObjects) {
    // base from depth: deeper => higher
    let score = depthValue * 30; // depth value 0..3 -> up to 90
    // object penalties
    const weights = { person: 20, car: 18, truck: 24, bus: 24, bicycle: 12, motorbike: 14, dog: 6 };
    detectedObjects.forEach(obj => {
        const key = obj.toLowerCase();
        if (weights[key]) score += weights[key];
        else score += 8; // generic object
    });
    // clamp
    if (score > 100) score = 100;
    return Math.round(score);
}

// Compose a friendly assessment
function composeAssessment(depthCat, waterRatio, objects, dangerScore) {
    let lines = [];
    if (depthCat.value === 0) {
        lines.push(`<b>Flood:</b> Not detected`);
    } else {
        lines.push(`<b>Flood:</b> Detected (${depthCat.category})`);
        lines.push(`• Estimated water coverage: ${(waterRatio*100).toFixed(1)}% of scan area`);
    }
    if (objects.length) {
        lines.push(`<b>Objects detected:</b> ${objects.join(', ')}`);
    } else {
        lines.push(`<b>Objects detected:</b> none`);
    }
    lines.push(`<b>Danger score:</b> ${dangerScore}/100`);
    // short recommendation
    let advice = "No immediate danger.";
    if (dangerScore >= 80) advice = "High danger — avoid area; do not drive or walk through water.";
    else if (dangerScore >= 50) advice = "Moderate danger — avoid driving; caution if walking.";
    else if (dangerScore >= 20) advice = "Low danger — proceed with caution.";
    lines.push(`<b>Advice:</b> ${advice}`);
    return lines.join('<br>');
}

// Update the on-screen info box
function updateScanInfo(html) {
    const box = document.getElementById('scanInfoBox');
    box.innerHTML = html;
}

// Main analysis function
async function analyzeFrame() {
    if (!video || video.readyState < 2 || !model) return;

    // draw current frame to hidden canvas (use overlay)
    const w = overlay.width;
    const h = overlay.height;
    ctx.drawImage(video, 0, 0, w, h);

    // define ROI centered inside overlay (the scanner frame)
    const roiW = w * (1 - ROI_PADDING * 2);
    const roiH = h * (1 - ROI_PADDING * 2);
    const roiX = (w - roiW)/2;
    const roiY = (h - roiH)/2;

    // grab image data
    const imageData = ctx.getImageData(0, 0, w, h);

    // compute water ratio inside ROI
    const waterRatio = computeWaterMaskRatio(imageData, { x: roiX, y: roiY, w: roiW, h: roiH });

    // object detection on the whole frame (or ROI crop for speed)
    const detections = await model.detect(video);

    // collect relevant objects overlapping ROI
    const relevantObjects = [];
    // draw overlay bbox for visualization
    ctx.clearRect(0,0,w,h);
    ctx.drawImage(video, 0, 0, w, h); // show frame to overlay
    // Draw ROI rectangle (optional visual)
    ctx.strokeStyle = "rgba(255,255,255,0.7)";
    ctx.lineWidth = 3;
    const roiRectX = roiX, roiRectY = roiY, roiRectW = roiW, roiRectH = roiH;
    ctx.strokeRect(roiRectX, roiRectY, roiRectW, roiRectH);

    detections.forEach(d => {
        const [x,y,width,height] = d.bbox;
        // draw a box
        drawBox(x, y, width, height, d.class, d.score, '#ff4444');
        // check overlap with ROI
        const centerX = x + width/2;
        const centerY = y + height/2;
        if (centerX >= roiRectX && centerX <= roiRectX + roiRectW &&
            centerY >= roiRectY && centerY <= roiRectY + roiRectH) {
            // Only include people/cars/truck/bus/bicycle/motorbike/dog as key hazard objects
            const cls = d.class.toLowerCase();
            if (['person','car','truck','bus','bicycle','motorbike','motorcycle','dog'].includes(cls)) {
                relevantObjects.push(cls === 'motorcycle' ? 'motorbike' : cls);
            }
        }
    });

    // get depth category
    const depthCat = estimateDepthCategory(waterRatio);

    // compute danger score
    const dangerScore = computeDangerScore(depthCat.value, relevantObjects);

    // compose assessment
    const assessmentHtml = composeAssessment(depthCat, waterRatio, relevantObjects, dangerScore);

    updateScanInfo(assessmentHtml);
}

// run AI loop
async function runAI() {
    updateScanInfo("Loading AI model...");
    await loadModel();
    // Run analyzeFrame at interval
    setInterval(analyzeFrame, ANALYZE_INTERVAL);
}

// load model (coco-ssd)
async function loadModel() {
    model = await cocoSsd.load();
    updateScanInfo("AI model loaded. Point camera at scene.");
}

// start everything
startScanner();
