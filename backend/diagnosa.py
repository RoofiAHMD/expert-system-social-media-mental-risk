import json
import logging
from typing import Any, Dict, List


logging.basicConfig(
    level=logging.INFO,
    format='[%(levelname)s] %(message)s'
)


def match_partial(facts: Dict[str, Any], cond: Dict[str, Any]) -> float:
    """
    Menghitung tingkat kecocokan parsial antara fakta user dan kondisi rule.
    - Hanya kondisi yang relevan (berisiko tinggi) yang dihitung cocok.
    - Hasil 0.0–1.0 menunjukkan proporsi kecocokan.
    """
    if not cond:
        return 0.0

    total = len(cond)
    matched = 0

    for k, v in cond.items():
        if k not in facts:
            continue

        fv = facts.get(k)


        if isinstance(v, dict):
            if 'gte' in v and fv >= v['gte']:
                matched += 1
            elif 'lt' in v and fv < v['lt']:
                matched += 1
        else:
            
            if v is True and fv is True:
                matched += 1

    score = matched / total
    return round(score, 2)


class ExpertSystem:
    def __init__(self, kb_path: str):
        with open(kb_path, 'r', encoding='utf-8') as f:
            self.kb = json.load(f)
        logging.info("✅ Knowledge base loaded successfully.")

    def diagnose(self, facts: Dict[str, Any]) -> Dict[str, Any]:
        """
        Melakukan inferensi menggunakan partial match scoring.
        Jika sebagian kondisi cocok, rule tetap memberi kontribusi skor parsial.
        """
        logging.info(f"🧩 Input fakta: {facts}")

        matched_rules: List[Dict[str, Any]] = []
        total_weight = 0.0
        weighted_sum = 0.0
        factor_scores = {}

        for rule in self.kb.get("rules", []):
            cond = rule.get("conditions", {})
            match_score = match_partial(facts, cond)

            if match_score >= 0.5:  
                risk_level = rule["conclusion"]["risk"]
                base_weight = rule.get("weight", 1)
                weight = base_weight * match_score
                total_weight += weight

                
                if risk_level == "Tinggi":
                    score_value = 3
                elif risk_level == "Sedang":
                    score_value = 2
                else:
                    score_value = 1

                weighted_sum += score_value * weight

                matched_rules.append({
                    "id": rule["id"],
                    "match_score": match_score,
                    "risk": risk_level,
                    "reason": rule["conclusion"]["reason"]
                })

                
                short_label = rule["id"]
                factor_scores[short_label] = round(match_score * score_value, 2)

                logging.info(
                    f"⚙️ Rule cocok: {rule['id']} ({match_score*100:.0f}% match, Risk: {risk_level})"
                )

        
        if not matched_rules:
            logging.info("ℹ️ Tidak ada rule yang cocok — menggunakan fallback.")
            return {
                "risk": "Tidak Terdeteksi",
                "reason": "Tidak ditemukan pola yang sesuai dengan kondisi kamu.",
                "recommendation": [
                    "Gunakan media sosial secara wajar dan tetap jaga keseimbangan digital."
                ],
                "matched_rules": [],
                "score_total": 0,
                "factor_scores": {}
            }

        
        avg_score = weighted_sum / total_weight if total_weight > 0 else 0

        
        if avg_score >= 2.5:
            risk = "Tinggi"
        elif avg_score >= 1.8:
            risk = "Sedang"
        else:
            risk = "Rendah"

        
        top_rules = sorted(matched_rules, key=lambda x: x["match_score"], reverse=True)[:2]
        reasons = [r["reason"] for r in top_rules]

        
        recommendations = []
        for r in self.kb.get("rules", []):
            if any(r["id"] == tr["id"] for tr in top_rules):
                recommendations.extend(r["conclusion"].get("recommendation", []))
        recommendations = list(dict.fromkeys(recommendations))  

        
        logging.info(f"🧮 Skor total: {weighted_sum:.2f} / Bobot total: {total_weight:.2f}")
        logging.info(f"📊 Skor rata-rata: {avg_score:.2f}")
        logging.info(f"✅ Risiko terdeteksi: {risk}")
        logging.info(f"🎯 Rule paling relevan: {[r['id'] for r in top_rules]}")

        return {
            "risk": risk,
            "reason": "; ".join(reasons),
            "recommendation": recommendations,
            "matched_rules": [r["id"] for r in top_rules],
            "score_total": round(avg_score, 2),
            "factor_scores": factor_scores
        }
