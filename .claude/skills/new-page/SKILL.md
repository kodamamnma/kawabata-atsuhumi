---
name: new-page
description: サイトに新しい固定ページ（WordPressのページテンプレート）を追加する手順。ページの新規作成を頼まれたとき、または /new-page で使う。
argument-hint: "[ページ名] [スラッグ]"
---

# 新規ページ作成

対象: $ARGUMENTS

## 0. 着手前の確認（不足があれば止めて質問する）
- `.claude/README.md` と `.claude/AGENTS.md` 第2部を読む
- ページ名・スラッグ・役割（1行で言えること）が決まっているか
- 原稿・画像の有無（無ければダミーにするか確認。実名・料金・文言は推測で書かない）

## 1. 既存ページから型を合わせる
- 作るファイルは `php/page-{スラッグ}.php`（WordPress はスラッグが一致する固定ページに自動で使う）
- 構成が近い既存テンプレート（`page-about.php` / `page-privacy.php` など）を1つ読み、`get_header()` → `<script type="text/babel">` → `get_footer()` の流れ、`Header` / `MobileMenu` / `Footer` / `Sidebar` の使い方、`menuOpen` の state、インデント・命名を合わせる
- `header.php` の共通コンポーネント（`Img` / `Badge` / `SH` など）で作れる部分は新規に作らない

## 2. マークアップ・スタイル
- 見た目はインラインスタイルで書き、色は必ず `C` を使う。無い値が必要なら追加せずユーザーに確認する
- レイアウトは最大幅 `1160px`・左右 `16px`、メイングリッドは `.layout-grid` / `.sidebar-content` を使う（スマホ対応は `style.css` の既存クラスに任せる）
- `h1` は1つ、見出しレベルを飛ばさない。画像は `alt`（装飾は `alt=""`）、固定画像は `IMGS` に追加して参照する
- 外部リンクは `target="_blank" rel="noreferrer"`、お問い合わせ導線は `/contact/`（mailto は使わない）
- PHPの値はエスケープ（`esc_url` 等）、URLは `home_url()` を使いドメインを直書きしない
- title・description・OGP は AIOSEO が出すので、テーマ側では書かない
- 非エンジニアが文言を直しやすいよう、テキストはJSXの上の方にまとめるなど平易な構造に置く

## 3. 仕上げ
- WordPress 管理画面で同じスラッグの固定ページを作る必要があることをユーザーに伝える
- ヘッダー・`MobileMenu`・フッターからのリンクが必要か確認する（追加する場合は `header.php` / `footer.php` を読んでから差分で）
- リンク切れが無いか確認する
- `.claude/README.md` の「php/ ファイル構成」と `.claude/AGENTS.md` 2-2 に新しいファイルを追加する
- 最後に `/finish` の手順で history.md 追記と報告を行う
