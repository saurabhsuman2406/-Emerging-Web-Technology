# server.py - serves this folder at http://localhost:8000 and echoes form data at /echo
# Run:  python server.py     then open  http://localhost:8000/16_login.html
from http.server import SimpleHTTPRequestHandler, HTTPServer
from urllib.parse import urlparse, parse_qsl
from html import escape
import sys

class Handler(SimpleHTTPRequestHandler):
    def echo(self, body=""):
        url = urlparse(self.path)
        if "multipart" in self.headers.get("Content-Type", ""):
            fields, body = [], f"(multipart form data, {len(body)} bytes, includes the uploaded file)"
        else:
            fields = parse_qsl(url.query or body)
        rows = "".join(f"<tr><td>{escape(k)}</td><td>{escape(v)}</td></tr>" for k, v in fields)
        page = f"""<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Server echo</title>
<style>body{{font-family:Arial;margin:16px}} td,th{{border:1px solid #999;padding:4px 10px}}
table{{border-collapse:collapse}} code{{background:#eee;padding:2px 5px}}</style></head><body>
<h3>Data received by the server</h3>
<p>Method: <code>{self.command}</code></p>
<p>URL requested: <code>{escape(self.path)}</code></p>
<p>Request body: <code>{escape(body) or "(empty)"}</code></p>
<table><tr><th>Field</th><th>Value</th></tr>{rows}</table></body></html>"""
        data = page.encode()
        self.send_response(200)
        self.send_header("Content-Type", "text/html; charset=utf-8")
        self.send_header("Content-Length", str(len(data)))
        self.end_headers()
        self.wfile.write(data)

    def do_GET(self):
        if self.path.startswith("/echo"):
            self.echo()
        else:
            super().do_GET()

    def do_POST(self):
        length = int(self.headers.get("Content-Length", 0))
        self.echo(self.rfile.read(length).decode("utf-8", "replace"))

port = int(sys.argv[1]) if len(sys.argv) > 1 else 8000
print(f"Open http://localhost:{port}/ in your browser (Ctrl+C to stop)")
HTTPServer(("localhost", port), Handler).serve_forever()
