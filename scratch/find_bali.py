with open(r'C:\Users\Rey Cannavaro\.gemini\antigravity\brain\b9708387-0cfe-4015-bcea-96ebb8426d2e\.system_generated\logs\transcript.jsonl', 'r', encoding='utf-8') as f:
    for line in f:
        if 'BALI' in line:
            import json
            try:
                data = json.loads(line)
                content = data.get('content', '')
                for l in content.split('\n'):
                    if 'BALI' in l:
                        print(l[:140])
            except:
                pass
