# ai_engine/main.py
# Entry point for the AI engine
# Can be run standalone or called from PHP via subprocess

import argparse
from models.emergency_detector import EmergencyDetector
from utils.preprocess import preprocess_frame, draw_detections
import cv2
import json
import sys

def main():
    parser = argparse.ArgumentParser(description="AI Traffic Emergency Detection")
    parser.add_argument("--url", type=str, help="MJPEG stream URL (IP Webcam)")
    parser.add_argument("--image", type=str, help="Single test image")
    parser.add_argument("--frames", type=int, default=10, help="Number of frames to process")
    parser.add_argument("--output", type=str, default="output.json", help="Save result to file")

    args = parser.parse_args()

    detector = EmergencyDetector()

    if args.url:
        print(f"Processing live stream: {args.url}")
        result = detector.detect_from_url(args.url, max_frames=args.frames)

        # Optional: save result
        with open(args.output, "w") as f:
            json.dump(result, f, indent=2)
        print(f"Result saved to {args.output}")
        print(json.dumps(result, indent=2))

    elif args.image:
        print(f"Processing image: {args.image}")
        frame = cv2.imread(args.image)
        if frame is None:
            print("Error: cannot read image")
            sys.exit(1)

        processed = preprocess_frame(frame)
        detection = detector.detect(frame)  # uses original frame for detection

        # Draw for visualization
        annotated = draw_detections(frame.copy(), detection["detections"])

        cv2.imwrite("annotated.jpg", annotated)
        print("Saved annotated.jpg")

        print(json.dumps(detection, indent=2))

    else:
        print("Usage:")
        print("  python main.py --url http://192.168.x.x:8080/video")
        print("  python main.py --image test.jpg")
        sys.exit(1)


if __name__ == "__main__":
    main()