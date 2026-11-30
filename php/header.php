<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="google-adsense-account" content="ca-pub-2831019593005123">

  <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-T6RB6ZMF');</script>
<!-- End Google Tag Manager -->

  <!-- Microsoft Clarity -->
  <script type="text/javascript">
      (function(c,l,a,r,i,t,y){
          c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
          t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
          y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
      })(window, document, "clarity", "script", "yr4kwjdxbj");
  </script>
  <!-- End Microsoft Clarity -->

  <?php wp_head(); ?>
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2831019593005123"
     crossorigin="anonymous"></script>
</head>
<body <?php body_class(); ?>>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-T6RB6ZMF"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div id="root"></div>
<?php
$categories = get_categories();
$cat_links = [];
foreach ( $categories as $category ) {
    $cat_links[$category->name] = get_category_link( $category->term_id );
}
$cat_links['すべて'] = home_url( '/' );
?>
<script>
window.WP_CAT_LINKS = <?php echo json_encode( $cat_links, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>;
</script>
<script type="text/babel">
const { useState, useEffect } = React;

const track = (name, params = {}) => {
  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({ event: name, ...params });
};

/* ─── Color tokens ─── */
const C = {
  main: '#1B3A6B', mainDark: '#122851', mainLight: '#EEF3FA',
  sub: '#2E5FA3', subLight: '#D0DCF0',
  accent: '#E07B1A', accentDark: '#B85E0D',
  t1: '#0F1B2E', t2: '#4A5568', t3: '#7A8A9E',
  border: '#D8E4F0', bg: '#F4F7FB', white: '#FFFFFF',
};

const CAT_COLORS = {
  '鉄道': C.main, '航空': '#0D5F7E', '船舶': '#1A6B4A',
  'バス': C.sub, '地域話題': '#6B3FA0', '鹿児島のイベント': '#B85E0D',
  '記者のひとりごと': '#C2185B',
  '鹿児島県民に読んでほしい記事': C.accent, '編集長一押しの記事': '#6B3FA0',
  'その他': C.t2,
};

const CATS = ['すべて', '鉄道', '航空', '船舶', 'バス', '地域話題', '鹿児島のイベント', '記者のひとりごと'];

/* ─── Images ─── */
const WIX = 'https://static.wixstatic.com/media/';
const IMGS = {
  orenjiShokudo: WIX + '5c3d68_d3607e0bed854215949bde07a0d50443~mv2.jpg/v1/fill/w_600,h_400,fp_0.50_0.50,q_90,enc_avif,quality_auto/5c3d68_d3607e0bed854215949bde07a0d50443~mv2.jpg',
  chagington:    WIX + '5c3d68_f1c0c291c0524258b294d22504d110c5~mv2.jpg/v1/fill/w_600,h_400,fp_0.50_0.50,q_90,enc_avif,quality_auto/5c3d68_f1c0c291c0524258b294d22504d110c5~mv2.jpg',
  fda:           WIX + '5c3d68_934c2e0bba0442e5a23866867d38ec57~mv2.jpg/v1/fill/w_600,h_400,fp_0.50_0.50,q_90,enc_avif,quality_auto/5c3d68_934c2e0bba0442e5a23866867d38ec57~mv2.jpg',
  kirishima:     WIX + '5c3d68_eafce25422044b07b1990ea4b0c99d90~mv2.webp/v1/fill/w_600,h_400,al_c,q_90,enc_avif,quality_auto/5c3d68_eafce25422044b07b1990ea4b0c99d90~mv2.webp',
  corporate:     WIX + '5c3d68_37f490f2219240859901a9958b0c1d92~mv2.jpg/v1/fill/w_600,h_400,al_c,q_80,enc_avif,quality_auto/5c3d68_37f490f2219240859901a9958b0c1d92~mv2.jpg',
  banner:        WIX + '5c3d68_7689e252580e4cc7a76481f5a9ddf184~mv2.jpg/v1/fill/w_1200,h_400,al_c,q_80,enc_avif,quality_auto/5c3d68_7689e252580e4cc7a76481f5a9ddf184~mv2.jpg',
  editor:        '<?php echo get_template_directory_uri(); ?>/representative_top.webp',
  googlePreferredBadge: '<?php echo get_template_directory_uri(); ?>/JA/google_preferred_source_badge_dark_JA.png',
  googlePreferredBadgeLight: '<?php echo get_template_directory_uri(); ?>/JA/google_preferred_source_badge_light_JA.png',
};

/* ─── Img ─── */
const Img = ({ h, tone = 'a', style = {}, src, alt = '' }) => {
  const pals = {
    a: ['#b8c8d8','#d8e4ec'], b: ['#b8c8b8','#d4e0d4'], c: ['#c8c4b4','#e0dcd0'],
    d: ['#c4b8c8','#dcd4e0'], e: ['#b8c0d0','#ced8e4'], f: ['#c8b8a8','#e0d4c4'],
  };
  const [c1, c2] = pals[tone] || pals.a;
  const [err, setErr] = React.useState(false);
  if (src && !err) {
    return <img src={src} alt={alt} onError={() => setErr(true)}
      style={{ height: h, flexShrink: 0, objectFit: 'cover', display: 'block', ...style }} />;
  }
  return <div style={{ height: h, background: `linear-gradient(135deg,${c1},${c2})`, flexShrink: 0, ...style }} />;
};

/* ─── Badge ─── */
const Badge = ({ children, color, outline = false, small = false }) => {
  const bg = color || C.main;
  return (
    <span style={{
      display: 'inline-block', fontSize: small ? 9 : 10, fontWeight: 700,
      padding: small ? '1px 5px' : '2px 7px', borderRadius: 2, lineHeight: 1.4,
      background: outline ? 'transparent' : bg,
      color: outline ? bg : '#fff',
      border: outline ? `1px solid ${bg}` : 'none',
      flexShrink: 0,
    }}>{children}</span>
  );
};

/* ─── SH ─── */
const SH = ({ children, color = C.main, extra }) => (
  <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', borderLeft: `4px solid ${color}`, paddingLeft: 10, marginBottom: 12 }}>
    <span style={{ fontSize: 15, fontWeight: 700, color: C.t1 }}>{children}</span>
    {extra && <span style={{ fontSize: 11, color: C.sub }}>{extra}</span>}
  </div>
);

/* ─── スポンサー広告枠の表示切り替え（すべての広告を止める際は false にする） ─── */
const SHOW_ADS = true;

/* ─── SponsorLabel（広告枠の上の「スポンサー広告欄」表記） ─── */
// 複数の枠を並べる場所では見出しを1つにまとめたいので、枠本体（AdSlot）と分けている
const SponsorLabel = () => {
  if (!SHOW_ADS) return null;
  return (
    <div style={{ fontSize: 11, fontWeight: 700, color: C.t3, letterSpacing: '0.08em', marginBottom: 6 }}>スポンサー広告欄</div>
  );
};

/* ─── i-mobile の広告枠（管理画面で発行されたタグの値。枠を増やすときはここに追加する） ─── */
// PC用とスマホ用で i-mobile のメディア（mid）が分かれているため、枠ごとに mid を持たせる
const IMOBILE_SCRIPT = 'https://imp-adedge.i-mobile.co.jp/script/v1/spot.js?20220104';
const IMOBILE_SLOTS = {
  articleTop:      { mid: 598950, asid: 1954684, id: 'im-a24d1253520a4995aa030dd9396471ed' },
  articleBottom:   { mid: 598950, asid: 1954683, id: 'im-9ee8daed3ae046c796cd57b89f5ec27f' },
  sidebar1:        { mid: 598950, asid: 1954685, id: 'im-8a8e3de9afea4511a6ca81f19d958318' },
  sidebar2:        { mid: 598950, asid: 1954686, id: 'im-e80218b08b714bf783b5f69e7795fbae' },
  spArticleTop:    { mid: 598997, asid: 1955257, id: 'im-43eca4b8adc040bcbff08db153f41fbf' }, // 320x50
  spTop:           { mid: 598997, asid: 1955258, id: 'im-4b76a600fd2a4fb9816db562fad5994c' }, // 320x100
  spArticleBottom: { mid: 598997, asid: 1955259, id: 'im-5d65c5454d434661a3cf70328faa231e' }, // 300x250
};

/* ─── IMobileAd（i-mobile の広告1枠） ─── */
// React は JSX 内の <script> を実行しないため、枠の div を描いた後にスクリプト読み込みと表示依頼を行う
const IMobileAd = ({ slot }) => {
  const s = IMOBILE_SLOTS[slot];
  useEffect(() => {
    if (!SHOW_ADS || !s || !document.getElementById(s.id)) return;
    if (!document.querySelector(`script[src="${IMOBILE_SCRIPT}"]`)) {
      const tag = document.createElement('script');
      tag.async = true;
      tag.src = IMOBILE_SCRIPT;
      document.head.appendChild(tag);
    }
    (window.adsbyimobile = window.adsbyimobile || []).push({ pid: 85824, mid: s.mid, asid: s.asid, type: 'banner', display: 'inline', elementid: s.id });

    // 広告が iframe で出るとクリックを直接拾えないため、ページからフォーカスが外れた瞬間に
    // フォーカス先がこの枠の iframe ならクリックとみなす（同じ iframe の連続クリックは1回と数える近似）
    const onBlur = () => {
      const el = document.activeElement;
      const box = document.getElementById(s.id);
      if (el && el.tagName === 'IFRAME' && box && box.contains(el)) {
        track('ad_click', { ad_slot: slot, asid: s.asid, method: 'iframe' });
      }
    };
    window.addEventListener('blur', onBlur);
    return () => window.removeEventListener('blur', onBlur);
  }, [slot]);
  if (!SHOW_ADS || !s) return null;
  return (
    <div
      id={s.id}
      onClick={(e) => {
        // 広告がページ内に直接描かれる場合は、リンクのクリックをそのまま数える
        if (e.target.closest && e.target.closest('a')) track('ad_click', { ad_slot: slot, asid: s.asid, method: 'link' });
      }}
    />
  );
};

/* ─── AdSlot（本文エリアの広告枠。「スポンサー広告欄」＋ i-mobile 1枠） ─── */
// slot：PC用の枠、spSlot：スマホ幅（767px以下）で代わりに出す枠。どちらかを省くとその画面幅では出さない
// PC用の枠をスマホで読み込むと無効な表示回数になるため、片方だけを描画する
const AdSlot = ({ slot, spSlot, style = {} }) => {
  const key = window.matchMedia('(max-width: 767px)').matches ? spSlot : slot;
  if (!SHOW_ADS || !key) return null;
  return (
    <div className="ad-space" style={{ marginBottom: 24, ...style }}>
      <SponsorLabel />
      <IMobileAd slot={key} />
    </div>
  );
};

/* ─── SidebarAds（サイドバーの広告枠。i-mobile 2枠を縦に並べ、見出しは全体で1つ） ─── */
const SidebarAds = () => {
  // スマホではサイドバーが display:none になるだけなので、見えない広告を読み込まないよう描画自体をやめる
  if (!SHOW_ADS || window.matchMedia('(max-width: 767px)').matches) return null;
  return (
    <div>
      <SponsorLabel />
      <div style={{ display: 'flex', flexDirection: 'column', gap: 10 }}>
        <IMobileAd slot="sidebar1" />
        <IMobileAd slot="sidebar2" />
      </div>
    </div>
  );
};

/* ─── PreferredSourceBadge（Google 検索で当サイトを優先ソースに追加してもらう公式バッジ） ─── */
const PreferredSourceBadge = ({ dark = false, method }) => (
  <a href="https://www.google.com/preferences/source?q=kagoshima-news.jp" target="_blank" rel="noreferrer"
    onClick={() => track('preferred_source_click', { method })}
    style={{ display: 'inline-block', lineHeight: 0 }}>
    <img src={dark ? IMGS.googlePreferredBadge : IMGS.googlePreferredBadgeLight} alt="Googleで優先ソースとして追加"
      width={115} height={36} loading="lazy" style={{ height: 36, width: 'auto' }} />
  </a>
);

/* ─── Header ─── */
const Header = ({ menuOpen, setMenuOpen }) => (
  <header style={{ background: C.white, borderBottom: `4px solid ${C.main}`, position: 'sticky', top: 0, zIndex: 200 }}>
    <div style={{ background: C.main, color: 'rgba(255,255,255,0.75)', padding: '4px 0' }}>
      <div style={{ maxWidth: 1160, margin: '0 auto', padding: '0 16px', display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
        <span style={{ fontSize: 'clamp(8px,2.5vw,11px)', whiteSpace: 'nowrap' }}>公共交通と地域文化を世の中へ</span>
        <div style={{ display: 'flex', gap: 16 }}>
          {[['X', 'https://x.com/kagoshimanewsjp'], ['Instagram', 'https://www.instagram.com/kagoshimanewsjp/'], ['TikTok', 'https://www.tiktok.com/@humitabitrafficnewsphoto']].map(([lbl, href]) => (
            <a key={lbl} href={href} target="_blank" rel="noreferrer" onClick={() => track('sns_click', { method: lbl })} style={{ color: 'rgba(255,255,255,0.75)', fontSize: 'clamp(8px,2.5vw,11px)' }}>{lbl}</a>
          ))}
        </div>
      </div>
    </div>
    <div style={{ maxWidth: 1160, margin: '0 auto', padding: '0 16px', height: 56, display: 'flex', alignItems: 'center', justifyContent: 'space-between' }}>
      <a href="<?php echo home_url('/'); ?>" style={{ display: 'flex', alignItems: 'center', gap: 10, textDecoration: 'none' }}>
        <div style={{ width: 5, height: 44, background: C.accent, borderRadius: 2 }}></div>
        <div>
          <div style={{ fontFamily: "'Noto Serif JP',serif", fontSize: 'clamp(13px,4.5vw,20px)', fontWeight: 700, color: C.main, lineHeight: 1.1, letterSpacing: -0.5, whiteSpace: 'nowrap' }}>鹿児島地域交通通信社</div>
          <div style={{ fontSize: 'clamp(7px,2vw,10px)', color: C.t3, letterSpacing: 1, marginTop: 1, whiteSpace: 'nowrap' }}>Kagoshima regional transport news agency</div>
        </div>
      </a>
      <button onClick={() => setMenuOpen(!menuOpen)} style={{ background: 'none', border: 'none', padding: '2px 4px', display: 'flex', flexDirection: 'column', alignItems: 'center', gap: 2, cursor: 'pointer' }}>
        <div style={{ width: 24, height: 18, display: 'flex', flexDirection: 'column', justifyContent: 'space-between' }}>
          {[0, 1, 2].map(i => (
            <span key={i} style={{
              display: 'block', width: 24, height: 2.5, background: C.main, borderRadius: 2,
              transition: 'all 0.3s ease',
              transform: i === 0 && menuOpen ? 'translateY(7.75px) rotate(45deg)' : i === 2 && menuOpen ? 'translateY(-7.75px) rotate(-45deg)' : 'none',
              opacity: i === 1 && menuOpen ? 0 : 1,
            }}></span>
          ))}
        </div>
        <span style={{ fontSize: 9, color: C.t2, fontWeight: 700, letterSpacing: '0.05em', lineHeight: 1 }}>メニュー</span>
      </button>
    </div>
  </header>
);

/* ─── MobileMenu ─── */
const MobileMenu = ({ open, onClose, onCategoryChange }) => {
  useEffect(() => {
    document.body.style.overflow = open ? 'hidden' : '';
    return () => { document.body.style.overflow = ''; };
  }, [open]);
  if (!open) return null;
  const menuSections = [
    {
      title: 'カテゴリ',
      items: [
        { label: 'すべての記事', catName: 'すべて' },
        { label: '🚃 鉄道',    catName: '鉄道' },
        { label: '✈️ 航空',    catName: '航空' },
        { label: '🚢 船舶',    catName: '船舶' },
        { label: '🚌 バス',    catName: 'バス' },
        { label: '📍 地域話題', catName: '地域話題' },
        { label: '📝 記者のひとりごと', catName: '記者のひとりごと' },
      ].map(item => ({
        label: item.label,
        action: () => {
          if (onCategoryChange) {
            onCategoryChange(item.catName);
          } else {
            const links = window.WP_CAT_LINKS || {};
            window.location.href = links[item.catName] || '<?php echo home_url("/"); ?>';
          }
          onClose();
        }
      })),
    },
    {
      title: 'コンテンツ',
      items: [
        { label: '記事一覧', href: '<?php echo home_url("/articles/"); ?>' },
        { label: '概要案内', href: '<?php echo home_url("/about/"); ?>' },
      ],
    },
    {
      title: '公式SNS・メディア',
      items: [
        { label: 'X（旧Twitter）', href: 'https://x.com/kagoshimanewsjp',             dot: '#000',    method: 'X' },
        { label: 'note',           href: 'https://note.com/humitabinewsphot',                dot: '#1A1A1A', method: 'note' },
        { label: 'Instagram',      href: 'https://www.instagram.com/kagoshimanewsjp/',          dot: '#C13584', method: 'Instagram' },
        { label: 'TikTok',         href: 'https://www.tiktok.com/@humitabitrafficnewsphoto', dot: '#010101', method: 'TikTok' },
      ],
    },
  ];
  return (
    <div style={{ position: 'fixed', top: 85, left: 0, right: 0, bottom: 0, zIndex: 190, background: 'rgba(15,27,46,0.55)' }} onClick={onClose}>
      <div style={{ position: 'absolute', top: 0, right: 0, width: '100%', maxWidth: 360, height: '100%', background: C.white, overflowY: 'auto', boxShadow: '-4px 0 24px rgba(15,27,46,0.15)', padding: '48px 0 32px' }} onClick={e => e.stopPropagation()}>
        {menuSections.map((section, si) => (
          <div key={si} style={{ padding: '0 24px', marginBottom: 24 }}>
            <div style={{ fontSize: 11, fontWeight: 700, color: C.t3, letterSpacing: '0.1em', textTransform: 'uppercase', marginBottom: 10, paddingBottom: 6, borderBottom: `2px solid ${C.border}` }}>{section.title}</div>
            <div style={{ display: 'flex', flexDirection: 'column', gap: 2 }}>
              {section.items.map((item, ii) => (
                item.href ? (
                  <a key={ii} href={item.href} target="_blank" rel="noreferrer" onClick={() => { if (item.method) track('sns_click', { method: item.method }); onClose(); }} style={{ display: 'flex', alignItems: 'center', gap: 10, padding: '10px 12px', borderRadius: 6, fontSize: 14, color: C.t1, textDecoration: 'none' }}
                    onMouseEnter={e => e.currentTarget.style.background = C.bg}
                    onMouseLeave={e => e.currentTarget.style.background = 'transparent'}
                  >
                    {item.dot && <span style={{ width: 8, height: 8, borderRadius: '50%', background: item.dot, flexShrink: 0 }}></span>}
                    {item.label}
                  </a>
                ) : (
                  <button key={ii} onClick={item.action} style={{ display: 'flex', alignItems: 'center', gap: 10, padding: '10px 12px', borderRadius: 6, fontSize: 14, color: C.t1, background: 'none', border: 'none', cursor: 'pointer', textAlign: 'left', width: '100%', fontFamily: 'inherit' }}
                    onMouseEnter={e => e.currentTarget.style.background = C.bg}
                    onMouseLeave={e => e.currentTarget.style.background = 'transparent'}
                  >
                    {item.label}
                  </button>
                )
              ))}
            </div>
          </div>
        ))}
        <div style={{ padding: '0 24px' }}>
          <div style={{ background: C.main, borderRadius: 8, padding: 20, color: '#fff' }}>
            <div style={{ fontSize: 11, opacity: 0.75, marginBottom: 4 }}>お問い合わせ</div>
            <div style={{ fontSize: 14, fontWeight: 700, marginBottom: 8 }}>情報提供・取材のご依頼</div>
            <a href="<?php echo home_url('/contact/'); ?>" onClick={() => track('contact_click', { method: 'menu' })} style={{ display: 'block', background: C.accent, color: '#fff', borderRadius: 6, padding: '10px 14px', fontSize: 13, fontWeight: 700, textAlign: 'center', textDecoration: 'none' }}>お問い合わせフォームへ →</a>
            <div style={{ fontSize: 10, opacity: 0.6, marginTop: 8, lineHeight: 1.6 }}>ご連絡はフォームで受け付けています（返信3営業日以内）。</div>
          </div>
        </div>
      </div>
    </div>
  );
};

/* ─── Footer ─── */
const Footer = () => (
  <footer style={{ background: C.mainDark, marginTop: 48, padding: '32px 0 20px' }}>
    <div style={{ maxWidth: 1160, margin: '0 auto', padding: '0 16px' }}>
      <div style={{ display: 'flex', gap: 10, alignItems: 'center', marginBottom: 16 }}>
        <div style={{ width: 4, height: 32, background: C.accent, borderRadius: 2 }}></div>
        <div>
          <div style={{ fontFamily: "'Noto Serif JP',serif", fontSize: 16, fontWeight: 700, color: '#fff' }}>鹿児島地域交通通信社</div>
          <div style={{ fontSize: 10, color: 'rgba(255,255,255,0.45)', letterSpacing: 1 }}>Kagoshima regional transport news agency</div>
        </div>
      </div>
      <div style={{ display: 'flex', gap: 20, flexWrap: 'wrap', marginBottom: 20 }}>
        {[
          ['X（旧Twitter）', 'https://x.com/kagoshimanewsjp', 'sns_click', 'X'],
          ['Instagram',      'https://www.instagram.com/kagoshimanewsjp/', 'sns_click', 'Instagram'],
          ['TikTok',         'https://www.tiktok.com/@humitabitrafficnewsphoto', 'sns_click', 'TikTok'],
          ['お問い合わせ',       '<?php echo home_url("/contact/"); ?>', 'contact_click', 'page'],
          ['プライバシーポリシー', '<?php echo home_url("/privacy/"); ?>'],
        ].map(([lbl, href, evt, method]) => (
          <a key={lbl} href={href} target="_blank" rel="noreferrer" onClick={evt ? () => track(evt, { method }) : undefined} style={{ color: 'rgba(255,255,255,0.55)', fontSize: 12 }}>{lbl}</a>
        ))}
      </div>
      <div style={{ marginBottom: 20 }}>
        <a href="https://www.google.com/preferences/source?q=kagoshima-news.jp" target="_blank" rel="noreferrer">
          <img src={IMGS.googlePreferredBadge} alt="Googleで優先ソースとして追加" style={{ height: 36 }} />
        </a>
      </div>
      <div style={{ borderTop: '1px solid rgba(255,255,255,0.1)', paddingTop: 16, display: 'flex', justifyContent: 'space-between', flexWrap: 'wrap', gap: 8 }}>
        <div style={{ fontSize: 11, color: 'rgba(255,255,255,0.35)' }}>© 鹿児島地域交通通信社 All Rights Reserved.</div>
        <div style={{ fontSize: 11, color: 'rgba(255,255,255,0.35)' }}>E-MAIL: info@kagoshima-news.jp</div>
      </div>
    </div>
  </footer>
);
</script>
