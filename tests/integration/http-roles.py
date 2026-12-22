#!/usr/bin/env python3
"""Exercise actual wp-login.php and wp-admin HTTP authorization in the CI-only site."""
import http.cookiejar
import json
import os
import urllib.error
import urllib.parse
import urllib.request
from pathlib import Path

assert os.environ.get("CI") == "true", "CI only"
fixture = json.loads(Path(os.environ["LBP_HTTP_FIXTURE"]).read_text())
BASE = "http://127.0.0.1:18765"
def request(client, path, data=None):
    body = urllib.parse.urlencode(data).encode() if data is not None else None
    try:
        with client.open(BASE + path, body, timeout=15) as response:
            return response.status, response.geturl(), response.read().decode("utf-8", "replace")
    except urllib.error.HTTPError as error:
        return error.code, error.geturl(), error.read().decode("utf-8", "replace")

def client_for(role, user=None):
    cookies = http.cookiejar.CookieJar()
    client = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cookies))
    if user:
        status, _, _ = request(client, "/wp-login.php")
        assert status == 200, f"{role}: login form"
        request(client, "/wp-login.php", {
            "log": user["login"], "pwd": user["password"], "wp-submit": "Log In",
            "redirect_to": BASE + "/wp-admin/profile.php", "testcookie": "1",
        })
        assert any(cookie.name.startswith("wordpress_logged_in_") for cookie in cookies), f"{role}: login not established"
        status, _, body = request(client, "/wp-admin/profile.php")
        assert status == 200 and "user_login" in body, f"{role}: authenticated profile"
        print(f"PASS {role}: actual login")
    return client

for role, user in list(fixture["users"].items()) + [("anonymous", None)]:
    client = client_for(role, user)
    for path in (
        "/wp-admin/edit.php?post_type=lbp_image_popup",
        "/wp-admin/post-new.php?post_type=lbp_image_popup",
        f"/wp-admin/post.php?post={fixture['campaign']}&action=edit",
    ):
        status, url, body = request(client, path)
        if role == "administrator":
            assert status == 200 and "wp-login.php" not in url, f"{role}: {path} ({status})"
        elif role == "anonymous":
            assert "wp-login.php" in url, f"{role}: {path} ({status})"
        else:
            assert status == 403 or (status == 500 and "not allowed" in body.lower()) or (status == 200 and "wp-login.php" in url), f"{role}: unauthorized admin access {path} ({status})"
        print(f"PASS {role}: expected admin route access")
    status, _, body = request(client, "/?rest_route=/wp/v2/lbp_image_popup")
    assert status == 404 and json.loads(body)["code"] == "rest_no_route", f"{role}: REST route {status}"
    print(f"PASS {role}: REST route absent")
