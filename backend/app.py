from flask import Flask, request, jsonify
from flask_cors import CORS
from diagnosa import ExpertSystem
import os

app = Flask(__name__)
CORS(app)

KB_PATH = os.path.join(os.path.dirname(__file__), 'knowledge_base.json')
es = ExpertSystem(KB_PATH)


@app.route('/diagnose', methods=['POST'])
def diagnose():
    data = request.get_json() or {}

    facts = {
        'use_hours': float(data.get('use_hours', 0)),
        'sleep_disturb': bool(data.get('sleep_disturb', False)),
        'fomo': int(data.get('fomo', 0)),
        'comparison': int(data.get('comparison', 0)),
        'exposure_negative': bool(data.get('exposure_negative', False)),
        'mood_low': bool(data.get('mood_low', False))
    }

    result = es.diagnose(facts)
    return jsonify({'status': 'ok', 'input': facts, 'result': result})


if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)
