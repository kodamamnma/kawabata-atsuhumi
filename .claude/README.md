# kawabata-atsuhumi — 鹿児島地域交通通信社

## サイト概要

- 日本語名称: 鹿児島地域交通通信社
- 英語名称: Kagoshima regional transport news agency
- 本番ドメイン: `kagoshima-news.jp`
- コンセプト: 「公共交通と地域文化を世の中へ」。鹿児島県内の公共交通・地域情報を中心に取材・報道する個人運営メディア（2019年YouTube「ふみたび」から、2026年に現名称へ）
- デザイン規約・コンポーネント仕様・カラートークン等は `AGENTS.md`（同じ `.claude/` 内）を参照

## リポジトリ構成

2つの実装が同居している。

- `html/` の `*.html`（`index.html` / `articles.html` / `article.html` / `about.html` / `contact.html` / `privacy.html`）
  静的HTML＋React（`@babel/standalone`）による初期プロトタイプ。`php/` の各PHPテンプレートは、これらのHTMLファイルのReactコードを元に作成された（例: `articles.html` → `archive.php`、`article.html` → `single.php`、`about.html` → `page-about.php`、`contact.html` → `page-contact.php`、`privacy.html` → `page-privacy.php`）。仕様変更時にどちらか一方だけ直して不整合を起こさないよう注意する。
- `php/` — **本番で稼働中のWordPressテーマ**。実質的にこちらが正。

### php/ ファイル構成（現状）

```
php/
├── style.css          テーマ情報・CSS
├── functions.php       テーマ設定、記事データ取得（kawabata_get_articles）、SRI付与
├── header.php           共通ヘッダー（<head>、カラートークン C、Header/MobileMenu/Img/Badge/SH/SponsorLabel/IMobileAd/AdSlot/SidebarAds/PreferredSourceBadge等の共通コンポーネント）
├── footer.php            共通フッター
├── index.php             トップページ
├── archive.php           記事一覧・カテゴリアーカイブ（ページネーションあり、2026-08-28〜）
├── page-articles.php     固定ページ「記事一覧」（スラッグ articles）用。中身は archive.php を require するのみ
├── single.php             個別記事ページ
├── page-about.php         「私たちについて」固定ページ
├── page-contact.php       「お問い合わせ」固定ページ
├── page-privacy.php       プライバシーポリシー固定ページ
├── js/app.js              補助JS
└── top-template.png       参考画像
```

- `plugins/kawabata-contact-form/` — 自作プラグイン「鹿児島地域交通通信社 お問い合わせフォーム」（2026-11-03〜）。`page-contact.php` のフォームの受信処理を担う（下記「有効化プラグイン」参照）。
- サイドバーは独立ファイル化されておらず、各テンプレート内に `Sidebar` コンポーネントとして直接実装されている。
- `404.php` は未作成（現状はWordPress標準の404挙動に依存）。

## WordPress管理画面での初期セットアップ

- `wp-config.php` に以下が必要（本番URLとhttps判定）:
  ```php
  define('WP_HOME', 'https://www.kagoshima-news.jp');
  define('WP_SITEURL', 'https://www.kagoshima-news.jp');
  if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
      $_SERVER['HTTPS'] = 'on';
  }
  define('WP_CACHE', false);
  ```
- 投稿 → カテゴリー に以下を作成しておく必要がある: `鉄道` / `航空` / `船舶` / `バス` / `地域話題` / `鹿児島のイベント` / `記者のひとりごと`（トップページの「鹿児島県民に読んでほしい記事」枠はカテゴリ `kagoshima`、「編集長一押しの記事」枠はカテゴリ `henshutyo` の最新公開記事を1件表示する。該当記事が無い枠は非表示）
- サイドバーの会社紹介画像は `php/images/corporate.jpg` を配置すると表示される（未配置の場合は非表示にフォールバック）
- 概要案内（`page-about.php`）の編集長メッセージの写真は `php/representative_top.webp`（`IMGS.editor`）
- キャッシュ系・JS圧縮系プラグインはReact/Babelインライン実行と競合しやすいため無効化推奨

## 有効化プラグイン

- **All in One SEO (AIOSEO) 4.9.9** — 記事ごとの title/description/canonical/OGP/Twitter Card/JSON-LD、および `sitemap.xml` 系を自動生成。テーマ側で同等の機能を重複実装しないこと（[history.md](history.md) 2026-07-08参照）。
- **鹿児島地域交通通信社 お問い合わせフォーム 1.0.0**（自作・`plugins/kawabata-contact-form/`）
  - `POST /wp-json/kawabata/v1/contact` で受信し、管理画面「お問い合わせ」に非公開投稿として保存したうえで `info@kagoshima-news.jp` へ通知メール（Reply-To＝送信者）。メール送信の成否は一覧の「通知メール」列で確認できる。
  - ご用件のキー（`tip` / `coverage` / `usage` / `ad` / `feedback` / `other`）はプラグインの `kcf_types()` と `page-contact.php` の `INQUIRY_TYPES` で一致させる。送信成功時にテーマ側で `contact_submit`（`inquiry_type`）を dataLayer に送る。
  - ボット対策：見えない入力欄（`website`）、表示から3秒未満の送信の破棄、同一IP10件／10分の制限。
  - **GitHub Actions のデプロイ対象外**（`php/` のみ配信のため）。フォルダをzipにして「プラグイン → 新規追加 → アップロード」で入れ、有効化する。

## デプロイ構成（GitHub Actions / FTP）

- `.github/workflows/deploy-production.yml` / `deploy-staging.yml` が `SamKirkland/FTP-Deploy-Action` で `php/` 配下のみをFTPデプロイする（`.git` / `.github` / `README.md` は除外）。
- 実際の接続先シークレット（`.github/workflows/deploy-production.yml` / `deploy-staging.yml` で参照）:
  - 本番: `SERVER_HOST` / `SERVER_USER` / `SERVER_PASSWORD` / `PRODUCTION_THEME_PATH`
  - ステージング: `STAGING_SERVER_HOST` / `STAGING_SERVER_USER` / `STAGING_SERVER_PASSWORD` / `STAGING_THEME_PATH`
  - `PRODUCTION_THEME_PATH`（例: `/public_html/wp-content/themes/kawabata-wp-theme/`）、`STAGING_THEME_PATH`（例: `/public_html/test/wp-content/themes/kawabata-wp-theme/`）
  - パスは先頭・末尾に必ず `/` を付ける。
  - 接続プロトコルは `ftps`（FTP over explicit TLS）・ポート21固定（`FTP-Deploy-Action@v4.3.5`）。
- ステージング環境を本番と同一データで作る場合、単純なFTPコピーはDB不整合を起こすため、`All-in-One WP Migration` プラグインで `.wpress` としてエクスポート→テスト用WordPressにインポートする方式を使う（エックスサーバー等は「WordPressコピー機能」でも可）。

## 外部リンク・SNS

コンポーネント実装での参照先は `AGENTS.md` の「2-9. 外部リンク・SNS」表を参照。

## 残課題

- `sidebar.php` / `404.php` は当初計画されていたが未作成のまま（サイドバーは各テンプレートにインライン実装されており実質不要になった可能性が高い。404は要否含め未確認）。
- AIOSEOのタイトルテンプレート設定はプラグイン管理画面側の調整が必要（[history.md](history.md) 2026-07-08参照）。

---
詳細な変更履歴は [history.md](history.md) を参照。
