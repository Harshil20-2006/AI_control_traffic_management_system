# ai_engine/utils/preprocess.py
# Helper functions for image preprocessing before feeding to model

import cv2
import numpy as np

def preprocess_frame(frame, target_size=(640, 640)):
    """
    Prepare frame for YOLO model:
    - Resize
    - Convert BGR → RGB
    - Normalize (0-1)
    - Add batch dimension if needed
    """
    # Resize keeping aspect ratio (letterbox)
    h, w = frame.shape[:2]
    scale = min(target_size[0] / h, target_size[1] / w)
    new_h, new_w = int(h * scale), int(w * scale)

    resized = cv2.resize(frame, (new_w, new_h), interpolation=cv2.INTER_LINEAR)

    # Create canvas
    canvas = np.full((target_size[0], target_size[1], 3), 114, dtype=np.uint8)  # gray padding
    canvas[:new_h, :new_w] = resized

    # Convert to RGB and normalize
    canvas = cv2.cvtColor(canvas, cv2.COLOR_BGR2RGB)
    canvas = canvas.astype(np.float32) / 255.0

    # Add batch dimension (for model input)
    canvas = np.expand_dims(canvas, axis=0)

    return canvas


def draw_detections(frame, detections):
    """
    Draw bounding boxes and labels on the original frame (for visualization)
    """
    for det in detections:
        if det["is_emergency"]:
            color = (0, 0, 255)  # red for emergency
        else:
            color = (0, 255, 0)  # green for normal

        x1, y1, x2, y2 = map(int, det["bbox"])
        label = f"{det['label']} {det['confidence']}%"
        cv2.rectangle(frame, (x1, y1), (x2, y2), color, 2)
        cv2.putText(frame, label, (x1, y1 - 10), cv2.FONT_HERSHEY_SIMPLEX, 0.6, color, 2)

    return frame


# Quick test
if __name__ == "__main__":
    # Example usage
    img = cv2.imread("test_image.jpg")  # put any test image in folder
    if img is not None:
        processed = preprocess_frame(img)
        print("Processed shape:", processed.shape)