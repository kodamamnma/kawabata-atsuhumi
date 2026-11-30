# Project History - 鹿児島地域交通通信社

このファイルは、プロジェクトの変更履歴を時系列（最新順）で記録するものです。

## 2026-12-01（スマホ用の i-mobile 広告3枠を設置）

- **スマホ幅（767px以下）向けに i-mobile の3枠（mid 598997）を設置した**（`php/header.php`、`php/single.php`、`php/index.php`、`.claude/AGENTS.md` 2-6）
  - 記事詳細の記事上 → asid 1955257（`spArticleTop`、320x50）、記事下（シェアの下）→ asid 1955259（`spArticleBottom`、300x250）、トップの「最新ニュース」の上 → asid 1955258（`spTop`、320x100）。サイズは依頼文の記載順から推定した。
  - スマホ幅では PC 用の記事上・記事下の枠（mid 598950）を描画せず、スマホ用に差し替える（クライアント判断）。PC 用の枠がスマホで読み込まれて無効な表示回数になるのを防ぐため。`AdSlot` に `spSlot` を追加し、トップの枠は `spSlot` だけを渡しているので PC では出ない。
  - PC とスマホで mid が異なるため、`IMobileAd` に直書きしていた mid を `IMOBILE_SLOTS` の各枠に持たせた。
  - 記事一覧ページにはスマホ用の広告を置いていない。
- 未対応・留意点: 画面幅は描画時に1回だけ判定するため、表示後に画面幅を変えても枠は切り替わらない（SidebarAds と同じ挙動）。asid とサイズの対応、実機での表示は未確認。JSXは Babel 7.29.0 で変換できることを確認済み。push（本番反映）は未実施。

## 2026-11-28（記事上に i-mobile 広告を追加）

- **記事詳細のタイトル（日付・シェアボタン）とアイキャッチ画像の間に、asid 1954684 の広告枠 `articleTop` を追加した**（`php/header.php` の `IMOBILE_SLOTS`、`php/single.php`、`.claude/AGENTS.md` 2-6）
  - タイトル・画像・本文は1枚のカードとしてつながっていたため、広告の位置で上下に分けた。タイトル側は下の角も丸め、画像側は上の角を丸めた。広告の上下の余白は 16px。
  - スマホ幅でも表示される（サイドバーの外にあるため）。
- 未対応・留意点: 実機での表示・広告サイズは未確認。push（本番反映）は未実施。

## 2026-11-28（i-mobile 広告タグの div id を最新に更新）

- **`IMOBILE_SLOTS` の3枠の `id`（elementid）を、管理画面で発行された最新タグの値に差し替えた**（`php/header.php`）
  - asid 1954683（記事下）→ `im-9ee8dae…`、1954685（サイドバー1）→ `im-8a8e3de…`、1954686（サイドバー2）→ `im-e80218b…`。asid・pid・mid は変更なし。
  - 貼られたタグのうち asid 1954685 は2回重複していたため1枠として扱った。
- 未対応・留意点: 新たに含まれていた asid 1954684 は、この後のエントリで記事上に設置した。push（本番反映）は未実施。

## 2026-11-28（i-mobile 広告のクリック計測を追加）

- **i-mobile の広告クリックを `ad_click`（`ad_slot` / `asid` / `method`）として dataLayer に送るようにした**（`php/header.php` の `IMobileAd`、`.claude/AGENTS.md` 2-3）
  - 広告が iframe で出るとクリックを直接拾えないため、ページからフォーカスが外れた瞬間にフォーカス先がその枠の iframe ならクリックとみなす（`method: 'iframe'`）。広告がページ内に直接描かれる場合はリンクのクリックをそのまま数える（`method: 'link'`）。
  - iframe 方式は近似：同じ広告を続けて2回クリックすると1回になる、キーボード操作でフォーカスが移っても数える、など。正確な値は i-mobile の管理画面と見比べる。
- 未対応・留意点: GTM 側に `ad_click` のトリガー（カスタムイベント）と GA4 イベントタグの作成が必要。i-mobile が iframe か直接描画かは実機で未確認。JSXは Babel 7.29.0 で変換できることを確認済み。push は未実施。

## 2026-11-28（i-mobile の広告を設置し、グレーの募集枠と置き換え）

- **i-mobile の広告3枠を設置し、`SHOW_ADS` を `true` に戻した**（`php/header.php`、`php/single.php`、`php/index.php`、`php/archive.php`、`php/page-about.php`）
  - 記事詳細の記事下（シェアバーと関連記事の間）に asid 1954683、各サイドバー（トップ・記事一覧・記事詳細・概要案内）に asid 1954685・1954686 を縦に2つ。どちらも「スポンサー広告欄」の表記付き。
  - 共通部品 `IMobileAd` を追加。React は JSX 内の `<script>` を実行しないため、描画後に `spot.js` を1回だけ読み込み、`adsbyimobile.push` で表示を依頼する。タグの値は `IMOBILE_SLOTS` に集約。
  - グレーの募集枠（`/contact/?type=ad` への導線・`contact_click` の `ad_slot` 計測）は廃止し、`AdSlot` / `SidebarAds` を i-mobile 用に作り直した（クライアント判断）。使わなくなったトップの最新ニュース上下・記事一覧の下・スマホメニューの枠（コメントアウト）は削除。
  - サイドバー広告はスマホ幅では描画しない。サイドバーは `display:none` で隠れるだけなので、見えない広告が読み込まれて表示回数が無効扱いになるのを避けるため。
  - 貼られたタグは4つだったが、1つ目と2つ目は同一（asid 1954683）だったため記事下の1か所にした。
- 未対応・留意点: JSXは Babel 7.29.0 で変換できることを確認済み。実機での広告表示・サイズ（サイドバー幅280pxに収まるか）は未確認。スマホでは記事下の1枠しか出ない。`main` への push（本番反映）は未実施。

## 2026-11-27（リポジトリ直下のmdファイルを .claude/ に整理）

- **直下にあった共通テンプレートの写し（`CLAUDE.md` / `README.md` / `history.md` / `agents/` / `rules/` / `skills/`）を整理し、必要なものだけ `.claude/` に移した**
  - `.claude/agents/code-reviewer.md`・`.claude/skills/finish/`・`.claude/skills/new-page/` は、汎用版（BEM・`:root` 変数・静的HTML前提）をこのサイトの規約（`C` トークン・WordPressテンプレート・AIOSEO・`.claude/history.md` の形式）に合わせて書き直した。
  - 移さずに削除：`CLAUDE.md`（共通作業ルール。AGENTS.md 第1部に統合済みで、上位の `HP/.claude/CLAUDE.md` も読み込まれる）、`README.md`（空の雛形）、`history.md`（別案件の記録）、`rules/code-style.md`（AGENTS.md 1-3 と同内容で、第2部と食い違う BEM 等を php に自動適用してしまうため）、空ファイル5つ。いずれも `HP/.claude/` に同じものが残っている。
  - 直下の `AGENTS.md` が自分自身（`@AGENTS.md`）を読み込んでいたため、`.claude/AGENTS.md` を読むよう案内を書き直した。AGENTS.md 2-2 のファイル構成に追記。
- 未対応・留意点: `/finish`・`/new-page` が候補に出るか、`/agents` に code-reviewer が出るかは未確認。コミットは未実施。

## 2026-11-24（各PHPテンプレートの広告枠呼び出しをコメントアウト）

- **全PHPテンプレートからスポンサー広告枠（`<AdSlot />` / `<SidebarAds />`）の呼び出し箇所をすべてコメントアウト**（`php/header.php`、`php/index.php`、`php/archive.php`、`php/single.php`、`php/page-about.php`）
  - 対象：トップ（最新ニュース上下2枠・サイドバー）、記事一覧（一覧下・サイドバー）、記事詳細（記事下・サイドバー）、概要案内（サイドバー）、ハンバーガーメニュー（下部）。
  - `php/header.php` の `SHOW_ADS = false` およびコンポーネント定義は残置（再表示時は各テンプレートのコメントアウト解除と `SHOW_ADS = true` への変更が必要）。
- 未対応・留意点: 実機確認は未実施。`origin/main` への push（本番反映）は未実施。

## 2026-11-24（スポンサー広告枠をすべて非表示に）

- **共通フラグ `SHOW_ADS = false` を追加し、すべてのスポンサー広告枠を一括非表示にした**（`php/header.php`、`.claude/AGENTS.md`）
  - `SponsorLabel` / `AdSlot` / `SidebarAds` が `SHOW_ADS === false` のとき `null` を返すように変更。`MobileMenu` 内のラッパー `div` も `SHOW_ADS` で条件分岐し、不要な余白が出ないようにした。
  - 対象箇所：トップ（最新ニュース上下2枠・サイドバー5枠）、記事一覧（一覧下1枠・サイドバー5枠）、記事詳細（記事下1枠・サイドバー5枠）、概要案内（サイドバー5枠）、ハンバーガーメニュー（下部1枠）。
  - 再表示するときは `php/header.php` の `const SHOW_ADS = false;` を `true` に戻すだけで全箇所が復活する。
  - Google AdSense（`<head>` のタグ・スクリプト）と記事詳細ページサイドバーの非固定表示（sticky解除）はクライアント判断で現状維持。
- 未対応・留意点: 実機確認は未実施。`html/` プロトタイプおよび未使用の `php/js/app.js` は未変更。

## 2026-11-21（トップのメイン欄の広告4枠を削除）

- **トップの「ピックアップ」と「最新ニュース」の間にあった 300×250 の広告4枠を削除**（`php/index.php`）。あわせて4枠専用だった `.ad-grid`（`php/style.css`）も削除。
  - 最新ニュースの上・下の広告枠（高さ90）、サイドバーの5枠、ハンバーガーメニュー内の枠は残している。
- 未対応・留意点: JSXは Babel 7.29.0 で変換できることを確認済み。実機確認は未実施。

## 2026-11-21（サイドバーのスポンサー広告を5枠に）

- **各サイドバーの広告枠を1枠（高さ180）→ 300×250 の5枠に変更**（`php/header.php`、`php/index.php`、`php/archive.php`、`php/single.php`、`php/page-about.php`）
  - 共通部品 `SidebarAds`（`SponsorLabel` 1つ＋`AdSlot ratio="6 / 5"` を5つ、間隔10px）を追加し、4ページのサイドバーで使用。サイドバー幅280pxのため、1枠は約280×233px で表示される。
  - **記事詳細ページのサイドバーの固定表示（sticky）を解除**（クライアント判断）。5枠で画面より縦に長くなり、固定表示のままでは下の枠が記事を読み終えるまで見えないため。目次はスクロールすると画面外へ流れる。
- 未対応・留意点: スマホではサイドバーが表示されないため、この5枠はPC・タブレットのみ。JSXは Babel 7.29.0 で変換できることを確認済み。実機確認は未実施。

## 2026-11-21（11/21打ち合わせ：スポンサー広告枠の追加・「優先するソースとして追加」ボタンの設置）

- **広告枠すべての上に「スポンサー広告欄」と表示**（`php/header.php`）
  - 見出しを `SponsorLabel` として切り出し、`AdSlot` は「見出し＋枠」を返す形に変更（`sponsor={false}` で見出しなし）。`style` は外側の要素に効くため、既存の呼び出し（`marginBottom` の指定）は変更なしで動く。
  - `AdSlot` に `ratio` を追加。指定すると高さ固定ではなく縦横比で表示する（300×250 の入稿バナー向けに `"6 / 5"`）。
- **トップの「ピックアップ」と「最新ニュース」の間に、300×250の広告枠を4つ追加**（`php/index.php`、`php/style.css`）：PCは2列×2段、スマホは1列（`.ad-grid`、767px）。見出しは4枠で1つ。
- **最新ニュースの上に広告枠（高さ90）を1つ追加**。既存の最新ニュースの下の枠は残した。
- **ハンバーガーメニューの最下部（お問い合わせの下）に300×250の広告枠を追加**（`php/header.php` MobileMenu）。スマホではサイドバーが出ないため。
- **Google「優先するソースとして追加」のバッジを設置**：記事のシェアボタン（X・LINE の横。記事の上下2か所）、トップのメイン欄（ミッションバナーの上）、各サイドバー（トップ・記事一覧・記事詳細・概要案内。お問い合わせの下・広告枠の上）。
  - 共通部品 `PreferredSourceBadge` を追加。フッターと同じ公式画像の白背景用（`JA/google_preferred_source_badge_light_JA.png`、`IMGS.googlePreferredBadgeLight`）を使用。フッターのバッジは変更していない。
  - クリック時に `preferred_source_click`（`method`: `share_bar` / `top` / `sidebar`）を dataLayer に送る。
- 未対応・留意点:
  - トップは「4枠の広告 → 最新ニュースの上の枠 → 最新ニュース」と広告が続き、「スポンサー広告欄」の見出しが2回並ぶ。見え方はクライアント確認が必要。
  - 料金・枠ごとの値段の差、実際のバナー画像の差し替え（画像URL・リンク先を `AdSlot` に渡す拡張）は未実装。広告のクリック計測は従来どおり、どの枠も `contact_click`（`method: 'ad_slot'`）で、枠ごとの区別はない。
  - GTM 側：`preferred_source_click` のトリガー・GA4タグの作成が必要。
  - JSXは Babel 7.29.0 で変換できることを確認済み。PHP構文チェック（php未インストール）・実機確認は未実施。`html/` プロトタイプは未変更。

## 2026-11-14（企業広告募集用のグレー広告枠を設置）

- **共通コンポーネント `AdSlot` を追加し、各ページに企業広告募集用のグレー広告枠を設置**（`php/header.php`、`php/index.php`、`php/single.php`、`php/archive.php`、`php/page-about.php`）
  - `header.php` に `AdSlot` コンポーネント（背景 `C.border`、破線枠 `C.t3`、ラベル「広 告」＋「広告掲載募集中（お問い合わせはこちら）」）を実装。クリック時は `/contact/?type=ad`（お問い合わせフォームの「広告・タイアップのご相談」選択状態）へ遷移し、`contact_click`（`method: 'ad_slot'`）を dataLayer に送信する。
  - 配置箇所：①トップページ（`index.php`）の「最新ニュース」と「その他の記事」の間（高さ90px）、②記事詳細ページ（`single.php`）の下部シェアバーと「関連記事」の間（高さ100px）、③記事一覧ページ（`archive.php`）の一覧・ページネーション下（高さ90px）、④各ページの右サイドバー（`index.php` / `single.php` / `archive.php` / `page-about.php`）のお問い合わせボックス下（高さ180px）。
- 未対応・留意点:
  - 実際の企業バナー画像が入稿された際は、`AdSlot` に画像URL・リンク先URLを渡す形に拡張するか該当箇所を差し替える。`html/` プロトタイプは未変更。

## 2026-11-03（Claude Code が AGENTS.md を自動で読むよう設定）

- **`.claude/CLAUDE.md` を新規作成し、`@AGENTS.md` で `.claude/AGENTS.md` を読み込むようにした**。Claude Code はセッション開始時に `.claude/CLAUDE.md` を自動で読み、そこから AGENTS.md も読み込まれる。規約は AGENTS.md だけに書き、CLAUDE.md には追記しない。
- 未対応・留意点: Codex 等の他エージェントはリポジトリ直下の `AGENTS.md` を探すため、引き続き自動では読まれない。初回の読み込み時に、外部ファイル読み込みの許可を求める確認が出る場合がある。

## 2026-11-03（CLAUDE.md を削除し、AGENTS.md を .claude/ へ移動）

- **`.claude/CLAUDE.md` を削除し、リポジトリ直下の `AGENTS.md` を `.claude/AGENTS.md` に移動**（クライアント判断）
  - `AGENTS.md` 内の統合元の説明・ファイル構成表・history へのリンクを移動後のパスに修正。`README.md` の `CLAUDE.md` 参照2か所を `AGENTS.md` に変更。
- 未対応・留意点: Claude Code はプロジェクトの `CLAUDE.md` を自動で読むが、`.claude/AGENTS.md` は自動では読まない。Codex 等もリポジトリ直下の `AGENTS.md` を読む仕様のため、`.claude/` 内では自動読み込みされない。上位の `HP/.claude/CLAUDE.md`（共通ルール）は引き続き読み込まれる。削除した `.claude/CLAUDE.md` は git の履歴から復元できる（未コミット）。

## 2026-11-03（AGENTS.md を作り直し）

- **`AGENTS.md` を、`HP/.claude/CLAUDE.md`（全案件共通の作業ルール）と `.claude/CLAUDE.md`（サイト規約＋汎用デザイン規約）を統合した内容に作り直し**
  - 旧 `AGENTS.md` は `.claude/CLAUDE.md` とタイトル以外同一だったため、Claude以外のエージェントが読めない共通作業ルールを第1部として取り込んだ。衝突時の優先順位（サイト規約 → 作業ルール → 汎用規約）を明記。
  - 実装と食い違っていた記述をコード・READMEに合わせて修正：単一HTML構成 → WordPressテーマ `php/` が正／記事データは `WP_ARTICLES` 等で受け渡し（`src_large` 含む）／レスポンシブは767pxで実装済み（タブレット専用は未実装）／`style.css` のレイアウト用クラス／`CATS` が `header.php`・`archive.php` の2か所にある点／お問い合わせは /contact/ に統一し mailto 不使用／自作プラグイン。存在しない `Breaking` コンポーネントの記述は削除。
- 未対応・留意点: `.claude/CLAUDE.md` は変更していない（古い記述が残ったまま）。同じ修正を反映するかは要確認。

## 2026-11-03（お問い合わせフォームの受信処理・用件別フォーム・mailto廃止）

- **自作プラグイン「鹿児島地域交通通信社 お問い合わせフォーム」を新規作成**（`plugins/kawabata-contact-form/kawabata-contact-form.php`）
  - これまでフォームは送信内容をどこにも送っていなかった。REST（`/wp-json/kawabata/v1/contact`）で受信し、管理画面「お問い合わせ」に保存＋ `info@kagoshima-news.jp` へ通知。`info@` の受信設定が未確認のため、メールが届かなくても内容が残る保存方式にした。
  - 外部ライブラリ・他プラグインは使っていない（Contact Form 7 等ではなく自作する方針はクライアント判断）。
- **お問い合わせページを用件別に変更**（`php/page-contact.php`）: CV監査レポートv2 #2の文言をそのまま採用（クライアント判断）。H1「お問い合わせ・情報提供・取材のご依頼」、リード、ご用件ラジオ（6種）、会社・団体名（取材・利用・広告のときだけ表示）、ご用件の詳細、関連資料のURL、ボタン「内容を送信する（3営業日以内に返信）」、プライバシー文言。`?type=tip` 等で用件を選んだ状態で開ける。完了画面にXフォロー・最新記事3本。送信成功時に `contact_submit` を dataLayer に送る。
- **mailto を廃止し /contact/ に統一**（`php/header.php` MobileMenu、`index.php` / `archive.php` / `single.php` / `page-about.php` のサイドバー）: ボタン「お問い合わせフォームへ →」と「ご連絡はフォームで受け付けています（返信3営業日以内）。」に置き換え。クリックで `contact_click`（`method`: `menu` / `sidebar` / `about`）。概要案内の「※お問い合わせはメールを優先してご利用ください」を削除し、フォームへの案内に変更。
  - プライバシーポリシー内のメールアドレス（mailto）とフッターの E-MAIL 表記は、運営者の連絡先として残置。
- 未対応・留意点:
  - **プラグインは自動デプロイされない**。zipで管理画面からアップロード・有効化が必要。有効化前にテーマを公開すると、フォームは送信エラー（メールアドレスの案内）になる。テーマより先にプラグインを入れること。
  - GTM側：`contact_submit` のトリガー・GA4イベントタグ作成とキーイベント登録、`contact_click` の `method` 値変更（`email` → `menu`/`sidebar`/`about`/`page`）の反映が必要。
  - JSXはBabel 7.29.0で変換できることを確認済み。PHP構文チェック（php未インストール）・実際の送信テスト・メール到達確認は未実施。`html/` プロトタイプは未変更。

## 2026-11-03（CV監査レポートv2のうち、判断不要の不具合を修正）

- **関連記事に閲覧中の記事自身が出る不具合を修正**（`php/functions.php`、`php/single.php`）: `ARTICLE_DATA` に `href`（パーマリンク）を追加し、`RELATED_ARTICLES` で同じ `href` を除外。
- **記事サイドバー「記事一覧を見る →」のリンク先をトップ（/）から /articles/ に変更**（`php/single.php`）
- **タグが無い記事では「タグ：」欄ごと非表示**（`php/single.php`）
- **概要案内の誤字修正**: 「公共交通の報じるようになったのは」→「公共交通を報じるようになったのは」（`php/page-about.php`）
- **お問い合わせフォームのラベルと入力欄を紐づけ**（`php/page-contact.php`）: `<label htmlFor>`・`id`・`name`・`autoComplete` を追加。見た目は変更なし。
- 未対応・留意点:
  - **フォームの送信処理が存在しない**。`handleSubmit` は完了画面に切り替えるだけで、入力内容はどこにも送られていない（テーマ内に `wp_mail` 等の受信処理なし）。これまでの送信はすべて失われている可能性が高い。実装方法はクライアント確認待ち。
  - フォームの文言変更（用件ラジオ・返信期限・編集長名）、mailto → /contact/ への統一、「メール優先」注記の削除、記事末CTA、AdSenseの /contact/ 除外は、文言・方針の確認が必要なため未着手。
  - トップの title 先頭「|」はAIOSEO管理画面のタイトル設定で直す（テーマ側の出力ではない）。記事の署名・構造化データの著者名は、WordPressユーザーの「ブログ上の表示名」が「鹿児島地域交通通信社」になっていることが原因と思われる（管理画面で要確認）。
  - `html/` プロトタイプは未変更。PHP構文チェック（php未インストール）・実機確認は未実施。

## 2026-10-21（編集長メッセージの写真枠を拡大）

- **編集長の写真の枠を 96×120px → 240×160px（3:2）に変更**（`php/page-about.php`）
  - 写真（1567×1045）と同じ縦横比にして、切り抜かずに全体が映るようにした（クライアント判断）。`maxWidth: '100%'` で狭い画面でもはみ出さない。
  - 写真と名前・挨拶の行に `flexWrap: 'wrap'` を追加し、文字側を `flex: '1 1 200px'` にした。スマホ幅では、文字が写真の右で細く潰れずに写真の下へ回り込む。
- 未対応・留意点: 実機確認は未実施。

## 2026-10-21（概要案内の編集長メッセージに写真を設定）

- **編集長メッセージの写真を `representative_top.webp` に変更**（`php/header.php`、画像 `php/representative_top.webp` を追加）
  - `IMGS.editor` の参照先を、存在しない `images/editor.jpg` から、テーマ直下の `representative_top.webp`（1567×1045）に変更。使用箇所は `page-about.php` の編集長メッセージ欄のみ。
  - 表示枠は従来どおり幅96px×高さ120px・`objectFit: 'cover'`。横長写真の中央が切り抜かれ、人物が収まる。
- 未対応・留意点: 画像はテーマ直下に置いたまま（`images/` には移動していない）。テーマのアップロード時に画像も含めること。実機確認は未実施。

## 2026-10-04（「ピックアップ設定」メタボックスを削除）

- **投稿画面の「ピックアップ設定」メタボックスと保存処理を削除**（`php/functions.php`）
  - トップの2枠はカテゴリで判定するようになり、メタボックスが表示に影響しなくなった。更新担当が迷わないよう削除（クライアント判断）。
  - 削除: `kawabata_register_metabox` / `kawabata_metabox_html` / `kawabata_save_metabox` と、それぞれのフック。
  - 記事データの `badge`（`kawabata_badge` の読み取り）は、速報・独自バッジ用として残置。
- 未対応・留意点: DBに残っている `kawabata_badge` の値（`citizens`/`editor`）は削除していない。本番ではどちらも未設定だったため、バッジとして表示される心配はない見込み。PHP構文チェック・実機確認は未実施。

## 2026-10-04（ピックアップ2枠をカテゴリで判定するよう変更）

- **トップの「編集長一押しの記事」「鹿児島県民に読んでほしい記事」枠を、カテゴリの最新記事で表示するよう変更**（`php/functions.php`、`php/index.php`）
  - 同日の「メタボックスのみで判定」方針を撤回（クライアント判断）。どの記事でもメタボックスが未指定のため、本番では両枠とも非表示だった。
  - `kawabata_get_pick()` の引数を、メタ値（`citizens`/`editor`）からカテゴリスラッグ（`kagoshima`/`henshutyo`）に変更。`category_name` で最新の公開記事を1件取得する。該当記事が無い枠は従来どおり非表示。
- 未対応・留意点: 「ピックアップ設定」メタボックスと保存処理（同じ枠の自動解除）は残っているが、トップの表示には影響しない。紛らわしければ削除を検討。PHP構文チェック（php未インストール）・実機確認は未実施。

## 2026-10-04（記者考察カテゴリを「記者のひとりごと」に統一）

- **カテゴリ「記者考察」の記事がトップ・カテゴリナビに出ない不具合を修正**（`php/functions.php`、`php/header.php`、`php/archive.php`）
  - 原因: コードは「記者考察」という名前のカテゴリで判定していたが、WordPress側のカテゴリ名は「記者のひとりごと」（slug: `reporter`）。名前が一致せず、該当記事は「その他」扱いになり、メニューの「📝 記者考察」は `WP_CAT_LINKS` にリンク先が無くトップへ戻っていた。
  - コード側の表記をすべて「記者のひとりごと」に統一（`CATS`・`CAT_COLORS`・MobileMenu・カテゴリ優先順位。色は `#C2185B` のまま）。表示名もWP側に合わせる（クライアント判断）。
- **「編集長一押しの記事」枠が非表示の件はコード変更なし**: 本番で `WP_PICK_EDITOR = null`。どの記事でも「ピックアップ設定」メタボックスで「編集長一押し」が選ばれていないため。判定はメタボックスのみの方針を維持（クライアント判断）。「鹿児島県民に読んでほしい記事」枠も同じ状態。
- 未対応・留意点: 投稿画面で各枠の記事を指定する作業が必要。未使用の `php/js/app.js` は未変更。PHP構文チェック（php未インストール）・実機確認は未実施。

## 2026-10-04（お問い合わせメールアドレス変更）

- **メールアドレスを `kagoshimaregionaltransport@kagoshima-news.jp` → `info@kagoshima-news.jp` に変更**（`php/` 全テンプレート、`php/js/app.js`、`html/` 全ファイル、`.claude/CLAUDE.md`）
  - 対象: `php/header.php`（MobileMenu）、`index.php`/`archive.php`/`single.php`/`page-about.php`（サイドバー等）、`page-privacy.php`（お問い合わせ・Eメールアドレス欄）、未使用の `js/app.js`、旧プロトタイプ `html/*.html` 一式。`mailto:` と表示テキストの両方を置換。
  - `.claude/CLAUDE.md` の外部リンク表に残っていた旧アドレス `humitabiphoto@gmail.com` も新アドレスに更新。
  - 置換後、旧アドレスで全文検索し残存なしを確認（過去の history.md の記述は除く）。
- 未対応・留意点: `info@kagoshima-news.jp` の受信設定（メールボックス／転送）が有効かは未確認。

## 2026-10-04（トップ記事画像の高解像度化・全体表示）

- **トップ記事（hero）の画像が荒く、切り抜かれていた点を修正**（`php/functions.php`、`php/index.php`）
  - 原因: 記事データの `src` は `medium`（約300px）サイズで、hero ではそれを全幅・高さ240px固定・`objectFit: 'cover'` で表示していたため、引き伸ばしで荒くなり、上下左右も切り抜かれていた。
  - `kawabata_format_article()` に `src_large`（`large` サイズ、既定で最大1024px）を追加し、hero のみ `src_large` を使用（無い場合は `src` にフォールバック）。カード類は従来どおり `medium`。
  - hero 画像を `height: auto` / `objectFit: 'contain'` にして切り抜かずに全体表示。高さは最小240px・最大480px（縦長写真で間延びしないため）。余白は `C.bg`。
  - ピックアップ2枠の配置（hero の下・最新ニュースの上、2列。1件のみなら半分の幅）は現状維持（クライアント確認済み）。
- 未対応・留意点: 実機での表示確認は未実施。`large` サイズはWordPress「設定 → メディア」の値に依存。CLAUDE.md の「記事データ構造」に `src_large` は未記載。

## 2026-10-04（トップページのピックアップ枠をメタボックス設定のみで決定するよう修正）

- **「編集長一押しの記事」枠に指定記事が出ず、最新記事が表示される不具合を修正**（`php/functions.php`、`php/index.php`）
  - 原因: トップの2枠（`PICK_CITIZENS` / `PICK_EDITOR`）は最新25件の `WP_ARTICLES` からカテゴリ名で探しており、26件目以降の記事は見つからず `ALL_ARTICLES[0]` / `[1]`（最新記事）にフォールバックしていた。また投稿画面「ピックアップ設定」メタボックスの値（`kawabata_badge`）はトップページで一切参照されていなかった。
  - `kawabata_get_pick( $badge )` を新設し、`kawabata_badge` が `citizens` / `editor` の公開記事を一覧とは別クエリで1件取得。`WP_PICK_CITIZENS` / `WP_PICK_EDITOR` としてJSに渡す。記事整形処理は `kawabata_format_article()` に切り出し、一覧と共用。
  - 判定はメタボックスのみ。カテゴリ「鹿児島県民に読んでほしい記事」「編集長一押しの記事」は枠の判定に使わない（クライアント判断）。
  - 未選択の枠は非表示。両方未選択なら `featured-section` ごと非表示（クライアント判断）。
  - メタボックス保存時、同じ枠を指定している他記事から `kawabata_badge` を自動削除し、各枠は常に1件になるようにした（クライアント判断）。リビジョン保存時は処理しない。
- **カテゴリバー・ハンバーガーメニューから2カテゴリを削除**（`php/header.php`、`php/archive.php`）
  - `CATS` と `MobileMenu` のカテゴリ欄から「鹿児島県民に読んでほしい記事」「編集長一押しの記事」を削除。`CAT_COLORS` は既存記事表示のため残置。
  - `functions.php` のカテゴリ優先順位からも2つを外し、カードには本来のカテゴリ（鉄道など）が出るようにした。
  - WordPress管理画面のカテゴリ自体は残置（クライアント判断）。
- 未対応・留意点: 従来カテゴリのみで一押し指定していた記事は枠に出なくなるため、メタボックスで再指定が必要。未使用の `php/js/app.js`・`html/` プロトタイプは未変更。PHP構文チェック・実機確認は未実施。

## 2026-09-11（Google「優先ソースに追加」バッジをフッターに設置）

- **フッターにGoogle優先ソース（Preferred Sources）ディープリンクバッジを追加**（`kawabata-wp-theme/header.php`）
  - Google公式ドキュメント（[優先ソース | Google 検索セントラル](https://developers.google.com/search/docs/appearance/preferred-sources?hl=ja#deeplink)）記載の2方式（`publisher.js`によるJS自動生成ボタン／画像+リンクによるディープリンク方式）のうち、`kawabata-wp-theme/JA/`に既に配置済みだった公式バッジ画像（light/dark、JA localized）を活かすためディープリンク方式を採用。`publisher.js`のscriptタグは追加していない（ディープリンク方式ではJS不要なため）。
  - `IMGS`に`googlePreferredBadge`（`JA/google_preferred_source_badge_dark_JA.png`）を追加。フッター背景が`C.mainDark`（濃紺）のため、暗い背景向けのdark版バッジ（白文字・黒背景）を選定。
  - 共通`Footer`コンポーネント（`header.php`）のSNS/リンク行と著作権行の間に、`https://www.google.com/preferences/source?q=www.kagoshima-news.jp`へのリンク付きバッジ画像を追加。`Footer`は全PHPテンプレート（`index.php`/`archive.php`/`single.php`/`page-about.php`/`page-contact.php`/`page-privacy.php`）から共通で呼ばれるため全ページに反映される。
  - ルート直下の旧プロトタイプ`*.html`一式は対象外（クライアント確認の結果、本番稼働中の`kawabata-wp-theme`のみに反映する方針）。同期不整合がある点に留意。

## 2026-09-06（プライバシーポリシーにAdSense条項を追加）

- **プライバシーポリシー：アクセス解析ツール条文を更新し、第三者配信広告（Google AdSense）に関する条文を新規追加**（`kawabata-wp-theme/page-privacy.php`、`privacy.html`）
  - `page-privacy.php`: 第4条（アクセス解析ツールについて）の文言をGoogleアナリティクス限定の表現に更新。新たに第5条（第三者配信の広告サービスについて／Google AdSense）を追加し、以降の条番号（旧第5条・第6条）を第6条・第7条に繰り下げ。
  - `privacy.html`（旧プロトタイプ）: 対応する「アクセス解析」項目を同文言に更新し、「第三者配信の広告サービスについて」項目を追加。ただし本ファイルは既に利用規約セクションが無いなど `page-privacy.php` と構成が乖離しており、完全な同一内容ではない点に留意。

## 2026-09-05（GA4二重計測の原因除去：gtag.js直書き削除）

- **`header.php` に直書きされていた `gtag.js`（測定ID `G-KZX3J6LMHK`）を削除**（`kawabata-wp-theme/header.php`）
  - GTM（`GTM-T6RB6ZMF`）側で既に同一測定ID `G-KZX3J6LMHK` の「GA4 - 基本設定」タグを作成・公開済みだったため、`<head>`内の直書きgtagスニペットと合わせて同一プロパティへ`page_view`が二重送信されていた。
  - `<head>`のGTMスニペット・`<body>`直後のnoscriptは残し、`gtag.js`のasyncスクリプトタグと`gtag('config', ...)`初期化ブロックのみを削除。
  - 残る計測経路: GTMの`GTM-T6RB6ZMF`（残す）／Site Kit経由`G-BQB0HD1LN5`（別途接続解除が必要、フェーズ1-3-1）。この2つの整理が完了すれば`page_view`は1回になる見込み。DebugViewでの実機確認は未実施。

## 2026-09-05（公式SNSアカウントURL変更）

- **X・InstagramのアカウントURLを新HP用に変更**（`kawabata-wp-theme/` 全ファイル、ルート直下 `*.html` 全ファイル、`md/CLAUDE.md`）
  - X: `https://twitter.com/humitabphotnews` → `https://x.com/kagoshimanewsjp`
  - Instagram: `https://www.instagram.com/humitabiphoto/` → `https://www.instagram.com/kagoshimanewsjp/`
  - `header.php`/`footer.php`相当のSNSリンク（Header上部・MobileMenu・Footer）だけでなく、各テンプレート（`index.php`/`archive.php`/`single.php`/`page-about.php`）内のLikeShare欄、および旧プロトタイプの `*.html` 一式、未使用の `js/app.js`、`md/CLAUDE.md`の外部リンク表まで同一URLを使い回していたため、置換漏れがないか `humitabphotnews`/`humitabiphoto` で全文検索して確認した。TikTok・note・メールアドレスは変更対象外（据え置き）。

## 2026-09-05（GA4/GTM計測改善 フェーズ2・追加修正）

- **FooterのSNSリンク配列にお問い合わせ・プライバシーポリシーが混在していた点を修正**（`kawabata-wp-theme/header.php`）
  - Footerのリンク配列（SNS3件＋お問い合わせ＋プライバシーポリシー）に一律で `sns_click` を割り当てる実装だったため、配列を `[label, href, evt, method]` 形式に変更し、リンクごとに発火するイベント名を明示。
  - お問い合わせ（`/contact/` への内部リンク）は `contact_click`（`method: 'page'`、MobileMenuのmailto版と区別）に振り分け。プライバシーポリシーは計測対象外のまま維持。
  - Header/MobileMenu/Footer間で `sns_click` の `method` 値（`X`/`Instagram`/`TikTok`）は表示ラベルの表記揺れ（例: Footerの「X（旧Twitter）」）とは独立してすでに統一済みであることを確認。

## 2026-09-04（GA4/GTM計測改善 フェーズ2）

- **クリック計測の実装**（`kawabata-wp-theme/header.php` / `archive.php` / `index.php`）
  - サイト全体がReactインラインスタイルでCSSクラスを持たないため、GTMの「クリック - すべての要素」トリガーが使えない。代わりにReactから直接 `dataLayer.push` する方式を採用。
  - `header.php` の `const { useState, useEffect } = React;` 直後に共通 `track(name, params)` 関数を追加。
  - `contact_click`（`method: 'email'`）: MobileMenu内のお問い合わせmailtoリンク。
  - `sns_click`（`method`: `X`/`Instagram`/`TikTok`/`note`）: Header上部・MobileMenu・Footerの各SNSリンク。MobileMenuの項目定義に `method` フィールドを追加し、ラベル文言（「X（旧Twitter）」等）と計測値を分離した。
  - `article_click`（`article_cat: cat`）: `archive.php`・`index.php` の `CardH`/`CardV` 記事カードの外側リンク。`single.php` には現状カードコンポーネントが存在しないため対象外（関連記事リンクは未実装＝フェーズ6の課題）。
  - GTM側（トリガー・変数・タグ、キーイベント登録、カスタムディメンション登録）はGTM/GA4管理画面での作業のため未着手。次のステップとして必要。

## 2026-09-04

- **記事一覧ページ：ページネーションが本番で一切機能していなかった不具合を修正**（`kawabata-wp-theme`）
  - クライアントより「記事一覧から過去記事が全部見れない、一部しか出てこない」と再度報告（[2026-08-28](#2026-08-28)でarchive.phpにページネーションを実装済みのはずだった）。
  - 本番の `/articles/`（固定ページ、スラッグ`articles`、page-id 8、page-template-default）を実機確認したところ、レスポンスされていたReactコードが `archive.php` ではなく `index.php`（トップページ用、ヒーロー記事＋最新4件＋残り以外は非表示）のものだった。原因は、`/articles/` がWordPressの固定ページであり、テーマに `page-articles.php`（および汎用の `page.php`）が存在しなかったため、テンプレート階層のフォールバックで `index.php` が使われていたこと。`archive.php` 自体のページネーション実装は正しかったが、本番のURLからは一度も呼ばれていなかった。
  - 対応: `kawabata-wp-theme/page-articles.php` を新規作成し、中身は `archive.php` を `require` するのみとした（`page-about.php`等スラッグ別テンプレートの既存の命名規則に合わせた。ロジックの重複を避けるため`require`方式を採用）。
  - REST API (`/wp-json/wp/v2/posts?per_page=1` のレスポンスヘッダ `X-WP-Total`) で確認したところ公開記事は306件あり、影響は大きかった（25件を超える約280件が実質閲覧不可能だった）。
  - **教訓**: `archive.php`という名前のテーマファイルは、投稿タイプアーカイブやカテゴリアーカイブにのみ自動適用され、固定ページには使われない。固定ページ経由で一覧ページを見せる場合は `page-{スラッグ}.php` を別途用意する必要がある。コード上の実装が正しくても、WordPressのテンプレート階層のどこで実際に呼ばれているかを本番HTMLで確認しないと気づけない類のバグだった。
- **個別記事ページ：段落の余白が不規則に大きく空く不具合を修正**（`kawabata-wp-theme/single.php`）
  - クライアントより「1行しか改行していないのに3行分くらい余白が空いてしまう」とスクリーンショット付きで報告。
  - 原因は `single.php` の記事本文表示処理内にあった「段落が3行を超えるごとに1行分の余白を自動追加する」独自JS処理（`applyReadableSpacing`、直前の段落の`clientHeight`から行数を逆算し`marginBottom`を上書きしていた）。この処理はCLAUDE.md/README双方に仕様として存在せず、8/5のコミットで追加されたものだったが、直前の段落の長さに応じて後続の余白が不規則に増減してしまい、意図と無関係な位置に大きな空白を生んでいた。
  - 対応: 当該JS処理を削除し、CSS側の固定値 `.article-body p { margin-bottom: 24px; }` による一定の余白のみに戻した。

## 2026-08-28

- **記事一覧ページ：過去記事が25件までしか閲覧できない不具合を修正**（`kawabata-wp-theme`）
  - クライアントより「記事一覧から過去記事が全部見れない」と報告。原因は `functions.php` の `kawabata_get_articles()` が `numberposts => 25`（最新25件固定）で投稿を取得しており、`archive.php` にページネーション機構が一切なかったため、25件を超える過去記事にアクセスする手段が存在しなかったこと。
  - `kawabata_get_articles()` を `get_posts()` から `WP_Query` ベースに変更し、`paged` 引数と `max_num_pages` を扱えるようにした（戻り値を配列 `[articles, max_pages]` の連想配列に変更。呼び出し元は `kawabata_enqueue()` のみで影響範囲は限定的）。
  - `kawabata_enqueue()` で現在の `paged`/`page` クエリ変数を取得し、`WP_CURRENT_PAGE` / `WP_MAX_PAGES` をJSに渡すよう追加。
  - `archive.php` に `Pagination` コンポーネントを新規実装（ページ番号送り方式、`get_pagenum_link()` のテンプレート置換パターンでURL生成）。「すべて」カテゴリ表示時のみ表示（カテゴリタブ切り替えは従来通りクライアントサイドフィルタのため、ページ送りとの整合性を考慮）。
  - 1ページあたりの件数（25件）は変更せず維持。件数上限の変更や「もっと見る」ボタン方式は今回未対応（クライアントにページ番号送り方式を確認済み）。
- **散らばっていた `.md` ファイルの整理**
  - `md/wordpress.md`（テーマ構築用プロンプト集）、`git_history.md`（6/11作業ログ）、`kawabata-wp-theme/README.md`（テーマ導入手順・旧版）を廃止し、内容を精査のうえ `CLAUDE.md` / `history.md` / `README.md` の該当箇所へ統合。詳細は各日付のエントリおよび `README.md` を参照。

## 2026-07-08

- **SEO対策：メタタグ実装の試行と方針転換、画像alt属性の最適化**（`kawabata-wp-theme`）
  - Search Console上で「鹿児島 情報発信」等のクエリがインプレッションはあるがクリック0だった問題を受け対応を開始。
  - 当初 `functions.php` に `kawabata_seo_meta()` を実装し、`<title>`/description/canonical/OGP/JSON-LDをテーマ側で動的出力しようとしたが、本番サイト（kagoshima-news.jp）を実機確認した結果 **All in One SEO (AIOSEO) 4.9.9 プラグインが既に有効化されており、記事ごとのtitle/description/canonical/OGP/Twitter Card/JSON-LD（BlogPosting・BreadcrumbList・Organization・Person）をすべて動的生成済み**であることが判明。テーマ側で重複実装するとタグの二重出力（無効なHTML、クローラー混乱）を招くため、`kawabata_seo_meta()` は撤回・削除し、`header.php`/`functions.php` を元の状態に戻した。
  - **教訓**: WordPressサイトのSEO対策時は、コードを書く前に必ず本番HTMLソース（`curl`等）を確認し、稼働中のSEOプラグイン（AIOSEO/Yoast等）の有無を把握すること。テーマファイルの静的解析だけでは既存のプラグイン挙動は分からない。
  - **robots.txt / サイトマップ確認**: 問題なし。`robots.txt` は `/wp-admin/` を除き全許可、`Sitemap: https://kagoshima-news.jp/sitemap.xml` と `sitemap.rss` を参照。AIOSEOが `post-sitemap.xml`/`page-sitemap.xml`/`category-sitemap.xml`/`addl-sitemap.xml` を自動生成・最新化しており対応不要。
  - **画像alt属性の最適化（実施）**: 共通 `Img` コンポーネント（`header.php`）が `alt` プロパティ自体を持たず、記事サムネイル画像に代替テキストが一切出力されていなかった。`alt` propを追加し、`index.php`・`archive.php`・`single.php`・`page-about.php` の全呼び出し箇所で記事タイトル（`title`/`item.title`/`art.title`/`heroArticle.title`）または適切な説明文（会社紹介写真・編集長写真等）を渡すよう修正。
  - 残課題：AIOSEOのタイトルテンプレート設定（トップページタイトルの先頭に不要な「|」が出ている等）はプラグイン管理画面側の設定なので、コード対応の範囲外。Search Consoleのクリック率推移は今後の管理画面側での継続観察が必要。

## 2026-06-24

- **WordPress テーマ カテゴリ表示バグ修正**（`kawabata-wp-theme`）
  - `index.php` 268-269行目: `PICK_CITIZENS` / `PICK_EDITOR` が両方 `cat === '鉄道'` を参照していた問題を修正。それぞれ正しいカテゴリ名（`鹿児島県民に読んでほしい記事` / `編集長一押しの記事`）に変更。
  - `functions.php`: `kawabata_get_articles()` と `kawabata_single_article_data()` のカテゴリマッチングをスラッグ＋名前の二重判定から名前の完全一致のみにシンプル化。`get_term_by` のスラッグフォールバックも削除。
  - 今後カテゴリを追加する場合は `functions.php` の `$priority_names` 配列と `index.php` の `CATS` 配列の両方を更新すること。

## 2026-06-11

- **Gitコミット履歴の巻き戻し作業（カテゴリ優先順位の試行錯誤）**（旧 `git_history.md` より統合）
  - 同日中に「カテゴリ優先順位 修正」（`738a666`）を目標状態として作業していたが、その後の「カテゴリ修正-2」で Revert/Reapply を複数回繰り返す試行錯誤が発生し、最終的に目標だった `738a666` の変更自体まで打ち消されてしまった。
  - 復旧方法として、強制プッシュによる履歴改変は行わず、`738a666` から一時ブランチ `develop-restored` を作成し、`git restore --source=develop-restored --worktree --staged .` で作業ツリーを丸ごと上書きしたうえで新規コミット（`9bab6d5`）として `main` に反映。コミット履歴自体は保持したまま、内容のみ目標状態に復元した。
  - **教訓**: 同一対象への Revert/Reapply の往復は変更の追跡を困難にする。方針を変える場合は都度 Revert するのではなく、目標コミットへ内容を復元する新規コミットを作る方が履歴が読みやすい。

## 2026-05-17

- **デプロイ自動化とステージング環境構築**（`.github/workflows/`、旧 `md/wordpress.md` より統合）
  - SSH（rsync）ベースだったGitHub Actionsのデプロイフローを `SamKirkland/FTP-Deploy-Action` によるFTPデプロイへ移行（`deploy-production.yml` / `deploy-staging.yml`）。`local-dir` を `./kawabata-wp-theme/` に限定し、`.git`/`.github`/`README.md` を除外。
  - 本番・ステージインが同一レンタルサーバーである前提で、FTP接続情報（`FTP_SERVER`/`FTP_USERNAME`/`FTP_PASSWORD`）は共通のGitHub Secretsとし、デプロイ先パスのみ `PRODUCTION_THEME_PATH` / `STAGING_THEME_PATH` で分離。
  - ステージング環境は単純なFTPコピーではDB周りが壊れるため、`All-in-One WP Migration` プラグインによる `.wpress` エクスポート/インポートで本番を丸ごと複製する方式を採用。詳細な運用手順は `README.md` の「デプロイ構成」を参照。
- **JSONインラインスクリプトのパースエラー修正**（`kawabata-wp-theme/functions.php`、旧 `md/wordpress.md` より統合）
  - CDNスクリプトにSRI（`integrity`属性）を付与する `script_loader_tag` フィルターで `str_replace(' src=', ...)` を使っていたため、`wp_add_inline_script()` が出力する記事本文JSON内の `<img src="...">` の ` src=` まで誤って置換され、JSON文字列が破損して `Uncaught SyntaxError` が発生していた。
  - `str_replace` を `preg_replace('/(<script\b[^>]*?) src=/i', ..., 1)` に変更し、`<script>` タグの `src=` のみ・1回限りに置換対象を限定して解決。この実装は現行の `functions.php` にそのまま残っている。

## 2026-05-01

- **英語名称の正式化**
  - `KAGOSHIMA TRAFFIC NEWS` から `Kagoshima regional transport news agency` へ全ての表記を変更。
  - フッター、ヘッダー、メタデータ等の整合性を確保。
- **レスポンシブ・タイポグラフィの実装**
  - ヘッダー内のタイトルおよびキャッチフレーズに `clamp()` 関数を導入。
  - 画面幅に応じてフォントサイズが流動的に変化し、スマートフォン表示でも1行に収まるように調整。
- **ナビゲーションの刷新（ハンバーガーメニュー導入）**
  - ヘッダー右端にラベル付きのハンバーガーボタンを設置。
  - `MobileMenu` コンポーネントを新規実装し、フルスクリーンオーバーレイ形式でカテゴリや会社情報を提供。
  - これに伴い、ヘッダーに配置されていた「概要案内」ボタンおよび「検索バー」をメニュー内へ統合・整理。
- **レイアウトの微調整**
  - メニューがヘッダーの下から出現するように z-index と position を調整。
  - メニュー展開時の背景スクロールを防止する処理を追加。

## 2026-04-30

- **開発規約（CLAUDE.md）の整備**
  - デザインガイドラインおよび共通コンポーネント規約を `CLAUDE.md` に統合。
  - プロジェクト固有のルールと汎用ルールの優先順位を定義。
