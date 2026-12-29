#!/bin/sh
# Walk through the running site: sign up, sign in, publish, comment. Fails on the first wrong answer.
set -eu
B="${BASE_URL:-http://localhost:8080}"
JAR=$(mktemp)
trap 'rm -f "$JAR"' EXIT
n=$(date +%s)
u="smoke$n"

post() { page=$1; shift; curl -sS -b "$JAR" -c "$JAR" "$@" "$B/$page"; }
expect() { [ "$1" = "$2" ] || { echo "FAIL $3: expected '$2', got '$1'"; exit 1; }; echo "ok $3"; }
has() { case "$1" in *"$2"*) echo "ok $3" ;; *) echo "FAIL $3: no '$2' on the page"; exit 1 ;; esac; }
hasnot() { case "$1" in *"$2"*) echo "FAIL $3: '$2' is on the page"; exit 1 ;; *) echo "ok $3" ;; esac; }

has "$(curl -sS "$B/")" "Alkaš" "home page"
expect "$(post ajax/add_article.php -d title=Nope -d intro=xxxxxxxxxxxxxxxxxxxx -d text=xxxxxxxxxxxxxxxxxxxxxxxxx)" "Nejdřív se přihlaste" "no article without signing in"
expect "$(curl -sS -b "login=admin" "$B/ajax/add_article.php" -d title=Nope)" "Nejdřív se přihlaste" "a hand-made cookie does not sign in"
expect "$(post ajax/reg.php -d username=Tester -d email=t@example.com -d login=$u -d 'pass=se<cret>12')" "Hotovo" "sign up"
expect "$(post ajax/reg.php -d username=Tester -d email=t@example.com -d login=$u -d pass=other1)" "Tento login je už obsazený" "login is unique"
expect "$(post ajax/auth.php -d login=$u -d pass=wrong-one)" "Tento uživatel neexistuje" "wrong password"
expect "$(post ajax/auth.php -d login=$u -d 'pass=se<cret>12')" "Hotovo" "sign in"
has "$(post article.php)" "article_send" "article form for the signed in"
expect "$(post ajax/add_article.php --data-urlencode "title=Title $n <b>bold</b>" -d intro=An-intro-long-enough-here --data-urlencode "text=Text long enough <script>alert(1)</script>")" "Hotovo" "publish"
home=$(curl -sS "$B/")
has "$home" "Title $n &lt;b&gt;" "article listed, markup shown as text"
id=$(printf '%s' "$home" | grep -o 'news.php?id=[0-9]*' | head -1 | cut -d= -f2)
curl -sS -o /dev/null "$B/news.php?id=$id" --data-urlencode "name=x" -d username=Ghost -d mess=from-nobody
hasnot "$(curl -sS "$B/news.php?id=$id")" "from-nobody" "no comment without signing in"
post "news.php?id=$id" -o /dev/null -d username=$u --data-urlencode "mess=Nice <img src=x onerror=alert(1)>"
page=$(post "news.php?id=$id")
has "$page" "Nice &lt;img" "comment saved, markup shown as text"
hasnot "$page" "<script>alert" "no script from the article"
expect "$(curl -sS -o /dev/null -w '%{http_code}' "$B/news.php?id=999999")" "404" "missing article"
expect "$(curl -sS -o /dev/null -w '%{http_code}' "$B/?page=-5")" "200" "strange page number"
post ajax/exit.php >/dev/null
has "$(post auth.php)" "auth_user" "signed out"
