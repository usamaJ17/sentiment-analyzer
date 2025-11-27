from flask import Flask, request, jsonify
from transformers import pipeline
import logging

# 1. Setup Logging (so we can see it in Docker logs)
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

app = Flask(__name__)

# 2. Load the AI Model (Downloads once on build/start)
logger.info("Loading Sentiment Model... (This might take a minute)")
sentiment_pipeline = pipeline("sentiment-analysis", model="distilbert-base-uncased-finetuned-sst-2-english")
logger.info("Model Loaded Successfully!")

@app.route('/analyze', methods=['POST'])
def analyze():
    # 3. Get data from request
    data = request.json
    text = data.get('text', '')
    
    if not text:
        return jsonify({"error": "No text provided"}), 400

    # 4. Run AI Inference
    result = sentiment_pipeline(text)[0]
    logger.info(f"Analyzed: '{text}' -> {result['label']}")
    
    # 5. Return JSON
    return jsonify({
        "label": result['label'],
        "score": round(result['score'] * 100, 2)
    })

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)