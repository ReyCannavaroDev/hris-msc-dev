with open(r'C:\Users\Rey Cannavaro\.gemini\antigravity\brain\b9708387-0cfe-4015-bcea-96ebb8426d2e\.system_generated\logs\transcript.jsonl', 'r', encoding='utf-8') as f:
    for line in f:
        if 'Banjarmasin' in line or 'banjarmasin' in line:
            import json
            try:
                data = json.loads(line)
                step = data.get('step_index')
                if step in [1412, 1422, 1423, 1424, 1425, 1450, 1455, 1545, 1549, 1595]:
                    content = data.get('content', '')
                    print(f'=== STEP {step} ===')
                    for l in content.split('\n')[:15]:
                        print(l[:120])
            except:
                pass
