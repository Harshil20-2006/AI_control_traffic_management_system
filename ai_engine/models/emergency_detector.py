# ai_engine/models/emergency_detector.py
# Emergency vehicle detector using YOLOv8 (pre-trained or custom)

from ultralytics import YOLO
import cv2

class EmergencyDetector:
    def __init__(self, model_path="yolov8n.pt"):
        """
        Initialize the detector.
        - Use 'yolov8n.pt' for general detection (includes person, car, truck, etc.)
        - Later replace with custom-trained model for ambulance/fire/police
        """
        print(f"Loading YOLOv8 model from: {model_path}")
        self.model = YOLO(model_path)
        self.emergency_classes = ['ambulance', 'fire truck', 'police car']  # will be used after custom training

    def detect(self, frame):
        """
        Run detection on a single frame (BGR image from OpenCV)
        Returns: dict with detection results
        """
        results = self.model(frame, verbose=False)

        detections = []
        for result in results:
            for box in result.boxes:
                cls_id = int(box.cls)
                conf = float(box.conf)
                label = result.names[cls_id]

                # For demo: treat any vehicle/high confidence as possible emergency
                # Later: match against custom class names
                is_emergency = conf > 0.65 and label in ['car', 'truck', 'bus']  # temporary logic

                detections.append({
                    "label": label,
                    "confidence": round(conf * 100, 1),
                    "is_emergency": is_emergency,
                    "bbox": box.xyxy.tolist()[0]  # [x1,y1,x2,y2]
                })

        return {
            "detections": detections,
            "has_emergency": any(d["is_emergency"] for d in detections),
            "count": len(detections)
        }

    def detect_from_url(self, stream_url, max_frames=10):
        """
        Test detection on a live MJPEG stream (IP Webcam style)
        """
        cap = cv2.VideoCapture(stream_url)
        if not cap.isOpened():
            return {"error": "Cannot open stream"}

        results = []
        frame_count = 0

        while frame_count < max_frames:
            ret, frame = cap.read()
            if not ret:
                break

            detection = self.detect(frame)
            results.append(detection)
            frame_count += 1

            # Optional: show live preview (for testing)
            # cv2.imshow("Live Detection", frame)
            # if cv2.waitKey(1) & 0xFF == ord('q'):
            #     break

        cap.release()
        # cv2.destroyAllWindows()

        return {
            "frames_processed": frame_count,
            "results": results,
            "any_emergency": any(r["has_emergency"] for r in results)
        }


# Quick test (run this file directly)
if __name__ == "__main__":
    detector = EmergencyDetector()
    print("Model loaded successfully")

    # Example: test with your IP Webcam URL
    test_url = "http://192.168.43.1:8080/video"  # ← change to your real phone IP
    print(detector.detect_from_url(test_url, max_frames=5))