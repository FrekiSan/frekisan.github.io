#!/usr/bin/env python3
import argparse, json, os, time

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--base-url', required=True, help='URL de base pointant vers le dossier tracks/ (se termine par /)')
    ap.add_argument('--tracks-dir', default='tracks', help='Dossier des pistes audio (par défaut: tracks)')
    ap.add_argument('--out', default='manifest.json', help='Fichier de sortie (par défaut: manifest.json)')
    args = ap.parse_args()

    files = [f for f in os.listdir(args.tracks_dir) if f.lower().endswith(('.mp3','.ogg','.m4a','.wav'))]
    files.sort()

    tracks = [{'title': os.path.splitext(f)[0], 'file': f, 'artist': ''} for f in files]

    manifest = {
        'updated_at': time.strftime('%Y-%m-%dT%H:%M:%SZ', time.gmtime()),
        'base_url': args.base_url,
        'tracks': tracks
    }

    with open(args.out, 'w', encoding='utf-8') as fp:
        json.dump(manifest, fp, ensure_ascii=False, indent=2)

    print(f"Écrit {args.out} avec {len(tracks)} pistes.")

if __name__ == '__main__':
    main()
