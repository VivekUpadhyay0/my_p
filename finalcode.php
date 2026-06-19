<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Vivek Upadhyay | Software Engineer Portfolio</title>
  <meta name="description" content="Premium animated portfolio for Vivek Upadhyay - Software Engineer from Delhi, India." />
  <style>
    :root {
      --bg: #06111f;
      --bg-soft: rgba(9, 18, 34, 0.72);
      --surface: rgba(13, 24, 42, 0.82);
      --surface-2: rgba(255, 255, 255, 0.06);
      --text: #eef5ff;
      --muted: #9fb2cc;
      --line: rgba(255, 255, 255, 0.09);
      --primary: #5eead4;
      --primary-2: #60a5fa;
      --accent: #c084fc;
      --success: #34d399;
      --shadow: 0 28px 90px rgba(0, 0, 0, 0.28);
      --radius-xl: 30px;
      --radius-lg: 22px;
      --nav-height: 78px;
      --gap: 110px;
      --max-width: 1220px;
    }

    body.light {
      --bg: #eff5ff;
      --bg-soft: rgba(255, 255, 255, 0.78);
      --surface: rgba(255, 255, 255, 0.86);
      --surface-2: rgba(16, 24, 40, 0.05);
      --text: #07111f;
      --muted: #5a6c85;
      --line: rgba(15, 23, 42, 0.1);
      --shadow: 0 20px 70px rgba(15, 23, 42, 0.14);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      min-height: 100vh;
      color: var(--text);
      background:
        radial-gradient(circle at 12% 18%, rgba(96, 165, 250, 0.18), transparent 24%),
        radial-gradient(circle at 88% 14%, rgba(192, 132, 252, 0.18), transparent 22%),
        radial-gradient(circle at 52% 78%, rgba(94, 234, 212, 0.13), transparent 24%),
        var(--bg);
      overflow-x: hidden;
      position: relative;
    }

    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.028) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.028) 1px, transparent 1px);
      background-size: 48px 48px;
      pointer-events: none;
      mask-image: radial-gradient(circle at center, rgba(0, 0, 0, 1) 35%, transparent 82%);
      -webkit-mask-image: radial-gradient(circle at center, rgba(0, 0, 0, 1) 35%, transparent 82%);
      z-index: 0;
      opacity: 0.8;
    }

    a { color: inherit; text-decoration: none; }
    button { font: inherit; background: none; border: none; color: inherit; cursor: pointer; }
    img, svg { display: block; max-width: 100%; }

    .progress-bar {
      position: fixed;
      inset: 0 auto auto 0;
      width: 0;
      height: 4px;
      z-index: 999;
      background: linear-gradient(90deg, var(--primary), var(--primary-2), var(--accent));
      box-shadow: 0 0 18px rgba(96, 165, 250, 0.4);
    }

    #particleCanvas {
      position: fixed;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      pointer-events: none;
      opacity: 0.92;
    }

    .container { width: min(var(--max-width), calc(100% - 28px)); margin: 0 auto; position: relative; z-index: 1; }
    .glass { background: var(--surface); border: 1px solid var(--line); box-shadow: var(--shadow); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }
    .section { padding-top: var(--gap); scroll-margin-top: 110px; }
    .hero.section { padding-top: 0; scroll-margin-top: 0; }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 10px 16px;
      border-radius: 999px;
      border: 1px solid rgba(94, 234, 212, 0.26);
      background: rgba(94, 234, 212, 0.08);
      color: var(--primary);
      font-size: 0.92rem;
      margin-bottom: 18px;
      width: fit-content;
    }
    .eyebrow::before {
      content: "";
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: currentColor;
      box-shadow: 0 0 0 7px rgba(94, 234, 212, 0.15);
      animation: pulse 2s infinite;
    }
    @keyframes pulse { 0%, 100% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.18); opacity: 0.75; } }

    .section-head { display: flex; align-items: end; justify-content: space-between; gap: 18px; flex-wrap: wrap; margin-bottom: 28px; }
    .section-head h2 { font-size: clamp(1.9rem, 4vw, 3.4rem); letter-spacing: -0.05em; line-height: 0.95; max-width: 16ch; }
    .section-head p { max-width: 720px; color: var(--muted); line-height: 1.75; }

    .nav-shell { position: sticky; top: 12px; z-index: 120; padding-top: 12px; }
    nav { min-height: var(--nav-height); display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 12px 16px; border-radius: 999px; }
    .brand { display: flex; align-items: center; gap: 14px; min-width: 0; }
    .brand-mark {
      width: 50px; height: 50px; border-radius: 18px; display: grid; place-items: center; font-weight: 900;
      letter-spacing: -0.06em; font-size: 1.1rem; color: #04111d;
      background: linear-gradient(135deg, var(--primary), var(--primary-2), var(--accent));
      box-shadow: 0 16px 34px rgba(96, 165, 250, 0.24); flex-shrink: 0;
    }
    .brand-text { min-width: 0; }
    .brand-text strong { display: block; font-size: 0.98rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .brand-text span { display: block; color: var(--muted); font-size: 0.84rem; }

    .nav-links { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; justify-content: center; }
    .nav-links a, .icon-btn, .pill-btn, .nav-resume {
      border-radius: 999px; padding: 11px 16px;
      transition: transform 0.25s ease, background 0.25s ease, border-color 0.25s ease, color 0.25s ease;
      border: 1px solid transparent;
    }
    .nav-links a { color: var(--muted); }
    .nav-links a:hover, .nav-links a.active, .icon-btn:hover, .pill-btn:hover, .nav-resume:hover {
      transform: translateY(-1px); background: rgba(255,255,255,0.08); border-color: var(--line); color: var(--text);
    }
    .nav-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
    .icon-btn { width: 46px; height: 46px; display: grid; place-items: center; background: rgba(255,255,255,0.05); border: 1px solid var(--line); }
    .nav-resume { background: linear-gradient(135deg, rgba(94,234,212,0.18), rgba(96,165,250,0.18)); border: 1px solid rgba(94,234,212,0.18); font-weight: 700; }
    .mobile-toggle { display: none; }

    .hero { height: 200px; min-height: 200px; display: grid; align-items: center; padding-top: 0; padding-bottom: 0; overflow: hidden; }
    .hero-grid { height: 100%; display: grid; grid-template-columns: 1fr; gap: 0; align-items: center; }
    .hero-kicker { display: inline-block; margin-bottom: 6px; color: var(--muted); font-size: 0.76rem; letter-spacing: 0.22em; text-transform: uppercase; font-weight: 800; }
    .hero-copy h1 { font-size: clamp(1.45rem, 3vw, 2.25rem); letter-spacing: -0.06em; line-height: 0.94; max-width: none; margin-bottom: 6px; }
    .hero-name { display: inline-block; background: linear-gradient(135deg, var(--text) 8%, var(--primary) 42%, var(--primary-2) 72%, var(--accent) 100%); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .hero-role { display: inline-block; color: var(--text); font-weight: 900; text-transform: uppercase; font-size: clamp(0.88rem, 1.4vw, 1.1rem); letter-spacing: 0.12em; margin-top: 4px; margin-left: 10px; vertical-align: middle; }
    .hero-subtitle { font-size: clamp(0.98rem, 1.35vw, 1.08rem); color: var(--muted); line-height: 1.65; max-width: 62ch; }
    .typed-line { min-height: 1.2em; font-weight: 800; color: var(--primary); font-size: 0.9rem; margin-bottom: 0; letter-spacing: 0.02em; }
    .hero .eyebrow,
    .hero .hero-subtitle,
    .hero .hero-actions,
    .hero .hero-pills,
    .hero .metrics,
    .hero .hero-side { display: none; }

    .hero-actions, .hero-pills, .metrics, .stack-marquee, .chip-wrap, .contact-actions, .footer-links { display: flex; flex-wrap: wrap; gap: 12px; }
    .hero-actions { margin-top: 18px; }
    .btn {
      min-height: 48px; display: inline-flex; align-items: center; justify-content: center; gap: 10px;
      padding: 0 20px; border-radius: 999px; border: 1px solid var(--line); font-weight: 800;
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease, background 0.25s ease;
    }
    .btn:hover { transform: translateY(-3px); box-shadow: 0 18px 40px rgba(0, 0, 0, 0.18); }
    .btn-primary { color: #04111d; border-color: transparent; background: linear-gradient(135deg, var(--primary), var(--primary-2)); }
    .btn-secondary { background: rgba(255,255,255,0.05); }

    .hero-pills { margin-top: 16px; }
    .pill { padding: 9px 13px; border-radius: 999px; border: 1px solid var(--line); color: var(--muted); background: rgba(255,255,255,0.05); }
    .pill strong { color: var(--text); }

    .metrics { margin-top: 18px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
    .metric-card, .story-card, .timeline-card, .service-card, .project-card, .skill-card, .cert-card, .resume-banner, .contact-card, .terminal-card, .education-card, .achievement-card { border-radius: var(--radius-xl); padding: 28px; }
    .metric-card { background: rgba(255,255,255,0.05); border: 1px solid var(--line); }
    .metric-card strong { display: block; font-size: clamp(1.6rem, 3vw, 2.25rem); margin-bottom: 6px; }
    .metric-card span { color: var(--muted); line-height: 1.6; font-size: 0.95rem; }
    .hero .metric-card { padding: 18px; }
    .hero-panel.metric-card { padding: 20px; }

    .hero-side { position: relative; min-height: auto; }
    .hero-panel { height: 100%; overflow: hidden; position: relative; }
    .hero-panel::before, .hero-panel::after { content: ""; position: absolute; border-radius: 50%; filter: blur(20px); opacity: 0.5; pointer-events: none; }
    .hero-panel::before { width: 220px; height: 220px; top: -80px; right: -50px; background: radial-gradient(circle, rgba(96,165,250,0.4), transparent 65%); }
    .hero-panel::after { width: 180px; height: 180px; left: -60px; bottom: -60px; background: radial-gradient(circle, rgba(192,132,252,0.32), transparent 65%); }
    .hero-panel-inner { position: relative; z-index: 1; display: grid; gap: 12px; }

    .profile-card { position: relative; perspective: 1800px; padding: 4px 0; }
    .photo-tilt-card { position: relative; transform-style: preserve-3d; border-radius: 34px; transition: transform 0.18s ease; transform: perspective(1800px) rotateX(var(--rotateX, 0deg)) rotateY(var(--rotateY, 0deg)); will-change: transform; }
    .photo-tilt-card::before { content: ""; position: absolute; inset: -2px; border-radius: inherit; background: linear-gradient(135deg, rgba(94,234,212,0.6), rgba(96,165,250,0.28), rgba(192,132,252,0.55)); z-index: 0; opacity: 0.9; }
    .photo-tilt-card::after { content: ""; position: absolute; inset: 0; border-radius: inherit; background: radial-gradient(circle at var(--pointerX, 50%) var(--pointerY, 50%), rgba(255,255,255,0.24), transparent 34%); mix-blend-mode: screen; opacity: 0.85; pointer-events: none; z-index: 3; }
    .photo-shell { position: relative; z-index: 1; padding: 14px; border-radius: inherit; overflow: hidden; background: linear-gradient(145deg, rgba(7, 16, 31, 0.92), rgba(11, 22, 40, 0.8)); border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 36px 70px rgba(0,0,0,0.28); }
    body.light .photo-shell { background: linear-gradient(145deg, rgba(255, 255, 255, 0.92), rgba(239, 245, 255, 0.9)); }
    .photo-badge { position: absolute; z-index: 4; top: 26px; left: 26px; display: inline-flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: 999px; font-size: 0.8rem; letter-spacing: 0.1em; text-transform: uppercase; color: #04111d; background: linear-gradient(135deg, var(--primary), var(--primary-2)); box-shadow: 0 12px 30px rgba(96,165,250,0.22); font-weight: 900; }
    .photo-frame { position: relative; overflow: hidden; border-radius: 28px; aspect-ratio: 1.02; background: #09111c; min-height: 360px; max-height: 420px; transform: translateZ(26px); border: 1px solid rgba(255,255,255,0.1); }
    .photo-frame::before { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(2,6,23,0.05) 0%, rgba(2,6,23,0.18) 48%, rgba(2,6,23,0.82) 100%), linear-gradient(135deg, rgba(94,234,212,0.1), transparent 32%, transparent 68%, rgba(192,132,252,0.12)); z-index: 2; pointer-events: none; }
    .profile-photo { position: relative; z-index: 1; width: 100%; height: 100%; object-fit: cover; object-position: center 62%; transform: scale(1.05); transition: transform 0.45s ease; filter: saturate(1.05) contrast(1.04); }
    .photo-tilt-card:hover .profile-photo { transform: scale(1.08); }
    .avatar-fallback { position: absolute; z-index: 0; inset: 0; display: grid; place-items: center; background: radial-gradient(circle at 28% 18%, rgba(94,234,212,0.4), transparent 28%), radial-gradient(circle at 80% 22%, rgba(192,132,252,0.34), transparent 32%), linear-gradient(145deg, #071427, #12223d 48%, #07101e); color: #fff; font-size: clamp(5rem, 11vw, 9rem); font-weight: 950; letter-spacing: -0.12em; }
    .avatar-fallback::after { content: "Add hero-profile.jpg to use your real photo"; position: absolute; bottom: 120px; left: 50%; transform: translateX(-50%); width: max-content; max-width: 90%; padding: 9px 12px; border-radius: 999px; color: rgba(255,255,255,0.86); background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); font-size: 0.78rem; letter-spacing: 0.02em; font-weight: 700; }
    .photo-caption { position: absolute; left: 0; right: 0; bottom: 0; z-index: 3; padding: 24px 22px 22px; background: linear-gradient(180deg, rgba(2,6,23,0) 0%, rgba(2,6,23,0.26) 18%, rgba(2,6,23,0.88) 100%); }
    .photo-role { display: inline-flex; margin-bottom: 10px; padding: 8px 12px; border-radius: 999px; border: 1px solid rgba(255,255,255,0.16); background: rgba(255,255,255,0.08); color: #f8fbff; font-size: 0.8rem; letter-spacing: 0.12em; text-transform: uppercase; font-weight: 900; backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); }
    .photo-caption h3 { margin: 0; font-size: clamp(1.5rem, 2.4vw, 2.05rem); line-height: 1; font-weight: 950; letter-spacing: -0.05em; color: #fff; text-shadow: 0 8px 26px rgba(0,0,0,0.34); }
    .photo-caption p { margin-top: 10px; color: rgba(237, 244, 255, 0.84); font-size: 0.95rem; line-height: 1.6; }
    .photo-float { position: absolute; z-index: 4; padding: 11px 14px; border-radius: 16px; border: 1px solid rgba(255,255,255,0.12); background: rgba(9,18,34,0.76); color: #f3f8ff; font-weight: 800; font-size: 0.88rem; backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); box-shadow: 0 18px 34px rgba(0,0,0,0.2); animation: float 5.2s ease-in-out infinite; transform: translateZ(40px); }
    body.light .photo-float { background: rgba(255,255,255,0.8); color: var(--text); }
    .photo-float.one { right: -8px; top: 72px; animation-delay: -0.5s; }
    .photo-float.two { left: -10px; bottom: 130px; animation-delay: -1.4s; }
    .photo-float.three { right: 18px; bottom: 118px; animation-delay: -2.1s; }
    @keyframes float { 0%, 100% { transform: translateZ(40px) translateY(0); } 50% { transform: translateZ(40px) translateY(-10px); } }

    .status-card, .mini-console, .quick-info-card { border-radius: var(--radius-lg); padding: 18px 20px; border: 1px solid var(--line); background: var(--surface-2); }
    .status-row, .detail-list, .contact-row, .edu-meta, .timeline-meta, .project-meta, .console-actions, .resume-actions { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .status-badge { display: inline-flex; align-items: center; gap: 8px; font-weight: 800; color: var(--success); }
    .status-badge::before { content: ""; width: 10px; height: 10px; border-radius: 50%; background: currentColor; box-shadow: 0 0 0 8px rgba(52, 211, 153, 0.14); animation: pulse 2s infinite; }

    .quick-info-grid, .services-grid, .projects-grid, .skills-grid, .cert-grid, .story-grid, .contact-grid, .about-grid, .journey-grid, .achievement-grid { display: grid; gap: 22px; }
    .quick-info-grid { grid-template-columns: repeat(2, 1fr); }
    h3, h4 { margin-bottom: 10px; }
    p { color: var(--muted); line-height: 1.75; }
    .mini-console { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace; font-size: 0.93rem; line-height: 1.8; }
    .hero-panel .mini-console, .hero-stack-compact { display: none; }
    .console-top { display: flex; align-items: center; gap: 8px; margin-bottom: 14px; }
    .dot { width: 11px; height: 11px; border-radius: 50%; }
    .dot.red { background: #fb7185; }
    .dot.yellow { background: #fbbf24; }
    .dot.green { background: #34d399; }
    .code-line { color: var(--text); }
    .code-line .cmd { color: var(--primary); }
    .code-line .text { color: var(--muted); }
    .code-line .highlight { color: var(--accent); }

    .stack-marquee { margin-top: 12px; overflow: hidden; position: relative; padding: 4px 0; }
    .stack-track { display: flex; gap: 12px; width: max-content; animation: marquee 18s linear infinite; }
    @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
    .stack-chip, .chip { white-space: nowrap; padding: 10px 14px; border-radius: 999px; border: 1px solid var(--line); background: rgba(255,255,255,0.05); color: var(--text); font-size: 0.92rem; }

    .about-grid { grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr); }
    .story-grid { grid-template-columns: repeat(2, 1fr); }
    .story-card, .service-card, .project-card, .skill-card, .cert-card, .contact-card, .education-card, .achievement-card, .resume-banner, .terminal-card, .timeline-card { position: relative; overflow: hidden; }
    .story-card::before, .service-card::before, .project-card::before, .skill-card::before, .cert-card::before, .education-card::before, .achievement-card::before, .resume-banner::before, .terminal-card::before, .timeline-card::before { content: ""; position: absolute; inset: auto -34px -34px auto; width: 160px; height: 160px; border-radius: 50%; background: radial-gradient(circle, rgba(94,234,212,0.12), transparent 68%); pointer-events: none; }
    strong { color: var(--text); }
    .detail-list { padding: 14px 16px; border-radius: 18px; border: 1px solid var(--line); background: rgba(255,255,255,0.04); margin-top: 12px; }
    .detail-list span:first-child { color: var(--muted); }

    .service-icon, .cert-index, .achievement-icon { width: 52px; height: 52px; border-radius: 18px; display: grid; place-items: center; font-size: 1.28rem; margin-bottom: 18px; background: linear-gradient(135deg, rgba(94,234,212,0.18), rgba(96,165,250,0.18)); border: 1px solid rgba(94,234,212,0.15); }
    .services-grid { grid-template-columns: repeat(4, 1fr); }
    ul { padding-left: 18px; }
    li { color: var(--muted); line-height: 1.7; margin-top: 8px; }

    .timeline-wrap { position: relative; display: grid; gap: 18px; padding-left: 28px; }
    .timeline-wrap::before { content: ""; position: absolute; left: 9px; top: 8px; bottom: 8px; width: 2px; background: linear-gradient(var(--primary), rgba(255,255,255,0.07)); }
    .timeline-card::after { content: ""; position: absolute; left: -27px; top: 28px; width: 18px; height: 18px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--primary-2)); box-shadow: 0 0 0 6px rgba(94,234,212,0.13); }
    .timeline-meta, .project-meta, .edu-meta { margin-bottom: 10px; color: var(--muted); font-size: 0.95rem; }

    .projects-grid, .skills-grid, .journey-grid, .contact-grid { grid-template-columns: repeat(2, 1fr); }
    .project-badge { display: inline-flex; align-items: center; gap: 8px; width: fit-content; padding: 9px 14px; border-radius: 999px; border: 1px solid rgba(94,234,212,0.18); background: rgba(94,234,212,0.08); color: var(--primary); font-size: 0.92rem; margin-bottom: 14px; }
    .chip-wrap { margin-top: 16px; }

    .skill-group { display: grid; gap: 14px; margin-top: 20px; }
    .skill-row { display: grid; gap: 7px; }
    .skill-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; font-size: 0.95rem; }
    .skill-bar { height: 12px; border-radius: 999px; overflow: hidden; background: rgba(255,255,255,0.06); border: 1px solid var(--line); }
    .skill-fill { width: 0; height: 100%; border-radius: inherit; background: linear-gradient(90deg, var(--primary), var(--primary-2), var(--accent)); box-shadow: 0 0 22px rgba(96,165,250,0.32); transition: width 1.2s cubic-bezier(0.22, 1, 0.36, 1); }

    .terminal-card { display: grid; gap: 18px; }
    .console-actions { gap: 10px; justify-content: flex-start; }
    .pill-btn { padding: 10px 14px; border: 1px solid var(--line); background: rgba(255,255,255,0.04); color: var(--muted); }
    .pill-btn.active { color: #04111d; border-color: transparent; background: linear-gradient(135deg, var(--primary), var(--primary-2)); }
    .console-output { list-style: none; padding: 18px; border-radius: 20px; background: rgba(255,255,255,0.04); border: 1px solid var(--line); min-height: 170px; }
    .console-output li::before, .resume-checks li::before { content: "• "; color: var(--primary); font-weight: 900; }
    .console-output li, .resume-checks li { list-style: none; margin-top: 8px; }
    .resume-checks { padding-left: 0; margin-top: 12px; }

    .cert-grid { grid-template-columns: repeat(3, 1fr); }
    .cert-index { font-weight: 900; color: var(--text); }
    .resume-banner { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: 18px; background: linear-gradient(135deg, rgba(94,234,212,0.08), rgba(96,165,250,0.08), rgba(192,132,252,0.08)), var(--surface); }
    .resume-actions { justify-content: flex-end; }
    .achievement-grid { grid-template-columns: repeat(4, 1fr); }
    .achievement-card strong { display: block; font-size: clamp(1.45rem, 2.2vw, 2rem); margin-bottom: 8px; }

    .contact-list { display: grid; gap: 14px; margin-top: 18px; }
    .contact-row { padding: 16px 18px; border-radius: 18px; border: 1px solid var(--line); background: rgba(255,255,255,0.04); }
    .contact-row span:first-child { color: var(--muted); }
    .contact-row a, .contact-row span:last-child { font-weight: 800; color: var(--text); word-break: break-word; }

    footer { padding: 84px 0 34px; }
    .footer-shell { border-top: 1px solid var(--line); padding-top: 24px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; color: var(--muted); }

    .back-top { position: fixed; right: 18px; bottom: 18px; width: 54px; height: 54px; border-radius: 50%; display: grid; place-items: center; background: linear-gradient(135deg, var(--primary), var(--primary-2)); color: #04111d; box-shadow: 0 18px 34px rgba(96,165,250,0.28); opacity: 0; transform: translateY(12px); pointer-events: none; transition: 0.3s ease; z-index: 130; }
    .back-top.show { opacity: 1; pointer-events: auto; transform: translateY(0); }
    .toast { position: fixed; left: 50%; bottom: 24px; transform: translateX(-50%) translateY(12px); padding: 14px 18px; border-radius: 999px; background: rgba(10, 16, 29, 0.94); border: 1px solid rgba(255,255,255,0.1); color: #fff; opacity: 0; pointer-events: none; transition: 0.3s ease; z-index: 200; text-align: center; max-width: calc(100% - 28px); }
    .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }
    .reveal { opacity: 0; transform: translateY(24px); transition: opacity 0.8s ease, transform 0.8s ease; }
    .reveal.visible { opacity: 1; transform: translateY(0); }
    .muted { color: var(--muted); }
    .small { font-size: 0.92rem; }

    @media (max-width: 1180px) { .services-grid, .achievement-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 1080px) {
      .hero-grid, .about-grid, .projects-grid, .skills-grid, .story-grid, .contact-grid, .journey-grid, .cert-grid, .resume-banner, .achievement-grid { grid-template-columns: 1fr; }
      .quick-info-grid, .metrics { grid-template-columns: repeat(2, 1fr); }
      .hero-side { min-height: auto; }
      .resume-actions { justify-content: flex-start; }
    }
    @media (max-width: 920px) {
      nav { border-radius: 28px; align-items: flex-start; flex-wrap: wrap; }
      .nav-links { width: 100%; display: none; justify-content: flex-start; padding-top: 6px; }
      .nav-links.open { display: flex; }
      .mobile-toggle { display: grid; }
    }
    @media (max-width: 760px) {
      :root { --gap: 84px; }
      .metrics, .quick-info-grid, .services-grid, .achievement-grid { grid-template-columns: 1fr; }
      .metric-card, .timeline-card, .service-card, .project-card, .skill-card, .cert-card, .story-card, .resume-banner, .contact-card, .terminal-card, .education-card, .achievement-card { padding: 22px; }
      .hero { height: 200px; min-height: 200px; padding-top: 0; padding-bottom: 0; }
      .photo-shell { padding: 10px; }
      .photo-frame { min-height: 300px; max-height: 340px; }
      .photo-badge { top: 18px; left: 18px; font-size: 0.72rem; letter-spacing: 0.08em; }
      .photo-float { font-size: 0.78rem; padding: 9px 12px; }
      .photo-float.one { right: 6px; top: 64px; }
      .photo-float.two { left: 8px; bottom: 118px; }
      .photo-float.three { right: 10px; bottom: 98px; }
      .footer-shell { flex-direction: column; align-items: flex-start; }
    }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      *, *::before, *::after { animation: none !important; transition: none !important; }
      .reveal { opacity: 1; transform: none; }
      #particleCanvas { display: none; }
    }
  </style>
</head>
<body>
  <div class="progress-bar" id="progressBar"></div>
  <canvas id="particleCanvas" aria-hidden="true"></canvas>

  <div class="container nav-shell">
    <nav class="glass" aria-label="Primary navigation">
      <a href="#home" class="brand" aria-label="Go to home section">
        <div class="brand-mark">VK</div>
        <div class="brand-text">
          <strong>Vivek Upadhyay</strong>
          <span>Software Engineer</span>
        </div>
      </a>
      <div class="nav-links" id="navLinks">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#services">What I Do</a>
        <a href="#experience">Experience</a>
        <a href="#projects">Projects</a>
        <a href="#skills">Skills</a>
        <a href="#contact">Contact</a>
      </div>
      <div class="nav-actions">
        <button class="icon-btn mobile-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
        <button class="icon-btn" id="themeToggle" aria-label="Toggle theme">☾</button>
        <a class="nav-resume" href="resume.html" target="_blank" rel="noreferrer">Resume</a>
      </div>
    </nav>
  </div>

  <main>
    <section class="hero section" id="home">
      <div class="container hero-grid">
        <div class="hero-copy reveal">
          <span class="eyebrow">Actively looking for Software Engineer / Software Developer opportunities</span>
          <span class="hero-kicker">Hello, I'm</span>
          <h1><span class="hero-name">Vivek Upadhyay</span><span class="hero-role">Software Engineer</span></h1>
          <div class="typed-line" id="typedLine" aria-live="polite"></div>
          <p class="hero-subtitle">
            I’m <strong>Vivek Upadhyay</strong>, a motivated <strong>Software Engineer</strong> from <strong>Ludhiana, Punjab</strong>. With internship experience in <strong>React.js, Node.js, PHP, MySQL, MongoDB, Bootstrap, REST APIs</strong>, database integration, debugging, and responsive UI development, I enjoy creating reliable software solutions that are technically solid, maintainable, and user-focused.
          </p>
          <div class="hero-actions">
            <a class="btn btn-primary" href="#projects">Explore My Work →</a>
            <a class="btn btn-secondary" href="resume.html" target="_blank" rel="noreferrer">Open Resume</a>
            <a class="btn btn-secondary" href="resume.html" download="Vivek_Kumar_Upadhyay_Resume.html">Download Resume</a>
          </div>
          <div class="hero-pills">
            <div class="pill"><strong>Location:</strong> Ludhiana, Punjab, India</div>
            <div class="pill"><strong>Education:</strong> BCA Graduate</div>
            <div class="pill"><strong>Role:</strong> Software Engineer</div>
            <div class="pill"><strong>Status:</strong> Available to Join</div>
          </div>
          <div class="metrics">
            <div class="metric-card glass reveal"><strong data-counter="30" data-suffix="%">0</strong><span>Improved page-load performance during internship projects through optimization.</span></div>
            <div class="metric-card glass reveal"><strong data-counter="5" data-suffix="+">0</strong><span>Application modules supported using API integration and database design.</span></div>
            <div class="metric-card glass reveal"><strong data-counter="24" data-suffix="h">0</strong><span>Working prototype delivered in a hackathon sprint with strong teamwork.</span></div>
          </div>
        </div>

        <div class="hero-side reveal">
          <div class="hero-panel glass metric-card">
            <div class="hero-panel-inner">
              <div class="profile-card">
                <div class="photo-tilt-card" data-tilt-card>
                  <div class="photo-shell">
                    <span class="photo-badge">Open to Work</span>
                    <div class="photo-frame">
                      <img class="profile-photo" src="hero-profile.jpg" alt="Vivek Kumar Upadhyay portrait" onerror="this.style.display='none';" />
                      <div class="avatar-fallback">VK</div>
                      <div class="photo-caption">
                        <span class="photo-role">Software Engineer</span>
                        <h3>Vivek Upadhyay</h3>
                        <p>Software Development · APIs · Databases · Web Applications</p>
                      </div>
                    </div>
                    <span class="photo-float one">⚡ React.js + Node.js</span>
                    <span class="photo-float two">🚀 Ready to Build</span>
                    <span class="photo-float three">📍 Delhi, India</span>
                  </div>
                </div>
              </div>

              <div class="status-card">
                <div class="status-row">
                  <div>
                    <strong>Current Availability</strong>
                    <p class="small muted">Open to full-time software engineer and junior developer roles</p>
                  </div>
                  <span class="status-badge">Available</span>
                </div>
              </div>

              <div class="quick-info-grid">
                <div class="quick-info-card"><h4>Local Time</h4><p id="liveClock">--:--:-- IST</p></div>
                <div class="quick-info-card"><h4>Speciality</h4><p>Frontend + Backend + APIs + Database Integration</p></div>
              </div>

              <div class="mini-console">
                <div class="console-top"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div>
                <div class="code-line"><span class="cmd">$ whoami</span></div>
                <div class="code-line"><span class="text">Software Engineer with practical web application experience</span></div>
                <div class="code-line"><span class="cmd">$ focus --skills</span></div>
                <div class="code-line"><span class="highlight">React.js</span> · <span class="highlight">Node.js</span> · <span class="highlight">PHP</span> · <span class="highlight">MySQL</span> · <span class="highlight">MongoDB</span></div>
                <div class="code-line"><span class="cmd">$ objective</span></div>
                <div class="code-line"><span class="text">Build clean, scalable and user-friendly web applications</span></div>
              </div>

              <div class="hero-stack-compact">
                <p class="small muted" style="margin-bottom: 12px;">Core tech stack</p>
                <div class="stack-marquee" aria-hidden="true">
                  <div class="stack-track">
                    <span class="stack-chip">React.js</span><span class="stack-chip">Node.js</span><span class="stack-chip">Express.js</span><span class="stack-chip">PHP</span><span class="stack-chip">MySQL</span><span class="stack-chip">MongoDB</span><span class="stack-chip">REST APIs</span><span class="stack-chip">Git & GitHub</span><span class="stack-chip">Bootstrap</span><span class="stack-chip">Responsive Design</span>
                    <span class="stack-chip">React.js</span><span class="stack-chip">Node.js</span><span class="stack-chip">Express.js</span><span class="stack-chip">PHP</span><span class="stack-chip">MySQL</span><span class="stack-chip">MongoDB</span><span class="stack-chip">REST APIs</span><span class="stack-chip">Git & GitHub</span><span class="stack-chip">Bootstrap</span><span class="stack-chip">Responsive Design</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="about">
      <div class="container">
        <div class="section-head reveal">
          <div><span class="eyebrow">About me</span><h2>Not just a fresher — a software engineer ready to contribute from day one.</h2></div>
          <p>My profile combines formal training, internship experience, practical project exposure, and a strong mindset for learning. I enjoy working across the software development cycle — from requirement understanding and UI implementation to APIs, database design, debugging, and deployment-ready delivery.</p>
        </div>
        <div class="about-grid">
          <div class="story-card glass reveal">
            <h3>Professional Summary</h3>
            <p>I am a motivated and detail-oriented <strong>Software Engineer</strong> with hands-on experience developing scalable web applications and software modules. During my internship at <strong>HB Infotech Solutions</strong>, I worked on real projects using <strong>React.js, Node.js, MySQL, MongoDB, Bootstrap, and CSS3</strong>. My contributions included improving performance, integrating third-party APIs, optimizing queries, debugging application issues, and revamping user interfaces for better usability and compatibility.</p>
            <p style="margin-top: 16px;">I am passionate about clean code, reusable components, responsive design, and building software that feels reliable and smooth.</p>
            <div class="chip-wrap"><span class="chip">Clean Code</span><span class="chip">Software Development</span><span class="chip">Problem Solving</span><span class="chip">Rapid Learning</span><span class="chip">Cross-Team Collaboration</span><span class="chip">User-Focused Design</span></div>
          </div>
          <div class="story-grid">
            <div class="story-card glass reveal">
              <h3>What makes me valuable</h3>
              <div class="detail-list"><span>Frontend</span><strong>Responsive, clean and modern UI implementation</strong></div>
              <div class="detail-list"><span>Backend</span><strong>Node.js and PHP based logic with API integration</strong></div>
              <div class="detail-list"><span>Databases</span><strong>MySQL and MongoDB schema handling</strong></div>
              <div class="detail-list"><span>Teamwork</span><strong>Internship + hackathon collaboration experience</strong></div>
            </div>
            <div class="story-card glass reveal">
              <h3>Career Objective</h3>
              <p>To join a high-impact software engineering team where I can apply my software development skills, learn from experienced mentors, and help create products that deliver real value to users.</p>
              <div class="detail-list"><span>Current Goal</span><strong>Junior / Entry-Level Software Engineer Role</strong></div>
              <div class="detail-list"><span>Preferred Work</span><strong>Web Applications, Product Development, APIs</strong></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="services">
      <div class="container">
        <div class="section-head reveal"><div><span class="eyebrow">What I do</span><h2>My portfolio shows exactly how I can help a team.</h2></div><p>These are the core areas where I can add value based on my training, internship work, and project execution.</p></div>
        <div class="services-grid">
          <div class="service-card glass reveal"><div class="service-icon">🎨</div><h3>Frontend Development</h3><p>I create responsive and user-friendly interfaces using HTML5, CSS3, JavaScript, React.js, and Bootstrap.</p><ul><li>Reusable React components</li><li>Responsive layouts for mobile and desktop</li><li>UI improvements for better engagement</li></ul></div>
          <div class="service-card glass reveal"><div class="service-icon">⚙️</div><h3>Backend Development</h3><p>I build backend logic and application workflows with Node.js, Express.js, and PHP.</p><ul><li>REST API integration</li><li>Server-side request handling</li><li>Modular logic for web platforms</li></ul></div>
          <div class="service-card glass reveal"><div class="service-icon">🗄️</div><h3>Database Design</h3><p>I work with relational and NoSQL databases to support clean, efficient, and scalable data flow.</p><ul><li>MySQL schema normalization</li><li>MongoDB integration</li><li>Query optimization and tuning</li></ul></div>
          <div class="service-card glass reveal"><div class="service-icon">🚀</div><h3>Performance & Delivery</h3><p>I focus on performance, reliability, and timely execution — especially in practical environments.</p><ul><li>~30% faster page performance</li><li>Cross-browser compatibility</li><li>Fast prototyping in hackathons</li></ul></div>
        </div>
      </div>
    </section>

    <section class="section" id="experience">
      <div class="container">
        <div class="section-head reveal"><div><span class="eyebrow">Experience</span><h2>Internship experience with measurable technical contribution.</h2></div><p>My hands-on internship involved building and improving real platforms with performance, APIs, databases, and UI/UX in focus.</p></div>
        <div class="timeline-wrap reveal">
          <article class="timeline-card glass">
            <div class="timeline-meta"><strong>Web Developer Intern</strong><span>HB Infotech Solutions</span><span>July 2025 – December 2025</span><span>Ludhiana, Punjab, India</span></div>
            <p>Developed and improved web application modules using modern frontend, backend, API, and database technologies.</p>
            <ul><li>Built software modules and web application features using React.js, Node.js, and MySQL.</li><li>Improved page load performance by approximately 30% through component optimization and efficient query tuning.</li><li>Integrated third-party REST APIs with normalized MySQL and MongoDB structures.</li><li>Supported seamless data flow across 5+ application modules.</li><li>Revamped UI/UX for client projects using Bootstrap and CSS3 with stable cross-browser compatibility.</li></ul>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="projects">
      <div class="container">
        <div class="section-head reveal"><div><span class="eyebrow">Projects & achievements</span><h2>Proof of execution in real work and competitive environments.</h2></div><p>These highlights combine product-focused internship work with high-speed hackathon execution.</p></div>
        <div class="projects-grid">
          <article class="project-card glass reveal"><span class="project-badge">🏢 Real-World Development</span><h3>Client-Focused Software / Web Platforms</h3><div class="project-meta"><span>Role: Web Developer Intern</span><span>Stack: React.js · Node.js · MySQL · MongoDB</span></div><p>Contributed to software/web platforms by improving frontend performance, integrating APIs, handling data flow, debugging issues, and redesigning interfaces for a better user experience.</p><div class="chip-wrap"><span class="chip">React.js</span><span class="chip">Node.js</span><span class="chip">Express.js</span><span class="chip">MySQL</span><span class="chip">MongoDB</span><span class="chip">Bootstrap</span></div><ul><li>Optimized component rendering and data queries for faster load time.</li><li>Integrated APIs and improved module-level data communication.</li><li>Enhanced UI consistency across Chrome, Firefox, and Safari.</li></ul></article>
          <article class="project-card glass reveal"><span class="project-badge">🏆 Hackathon Achievement</span><h3>ByteVerse Hackathon 1.0</h3><div class="project-meta"><span>CGC Group of Institutions</span><span>September 27–28, 2025</span></div><p>Led automation development and a real-time search engine implementation for team <strong>HBS Coders</strong> during a 24-hour sprint under Open Innovation.</p><div class="chip-wrap"><span class="chip">Automation</span><span class="chip">Real-Time Search</span><span class="chip">Open Innovation</span><span class="chip">Rapid Prototyping</span></div><ul><li>Delivered a working prototype within 24 hours.</li><li>Advanced to the second round among competing teams.</li><li>Demonstrated strong teamwork, problem-solving, and speed.</li></ul></article>
        </div>
      </div>
    </section>

    <section class="section" id="insights">
      <div class="container">
        <div class="section-head reveal"><div><span class="eyebrow">Interactive profile console</span><h2>A smarter way to present your profile.</h2></div><p>This section lets recruiters explore summary, experience, skills, and contact details interactively.</p></div>
        <div class="terminal-card glass reveal">
          <h3>Developer Console</h3><p>Click a tab to inspect different parts of my profile.</p>
          <div class="console-actions" id="consoleActions"><button class="pill-btn active" data-console="summary">Summary</button><button class="pill-btn" data-console="experience">Experience</button><button class="pill-btn" data-console="skills">Skills</button><button class="pill-btn" data-console="contact">Contact</button></div>
          <ul class="console-output" id="consoleOutput"><li>Software Engineer with internship experience in React.js, Node.js, PHP, MySQL, and MongoDB.</li><li>Focused on clean code, debugging, REST APIs, database handling, responsive UI, and maintainable software modules.</li><li>Looking to contribute to a strong engineering team in a junior software engineer / software developer role.</li></ul>
        </div>
      </div>
    </section>

    <section class="section" id="skills">
      <div class="container">
        <div class="section-head reveal"><div><span class="eyebrow">Skills</span><h2>Software engineering skills across development, APIs, databases, and delivery.</h2></div><p>Technologies and concepts I use in practical software development.</p></div>
        <div class="skills-grid">
          <article class="skill-card glass reveal"><h3>Core Software Development Skills</h3><p>Hands-on technical skills used across internship work and training.</p><div class="skill-group"><div class="skill-row"><div class="skill-head"><strong>HTML5 / CSS3</strong><span>90%</span></div><div class="skill-bar"><div class="skill-fill" data-width="90%"></div></div></div><div class="skill-row"><div class="skill-head"><strong>JavaScript (ES6+)</strong><span>88%</span></div><div class="skill-bar"><div class="skill-fill" data-width="88%"></div></div></div><div class="skill-row"><div class="skill-head"><strong>React.js</strong><span>86%</span></div><div class="skill-bar"><div class="skill-fill" data-width="86%"></div></div></div><div class="skill-row"><div class="skill-head"><strong>Node.js / Express.js</strong><span>82%</span></div><div class="skill-bar"><div class="skill-fill" data-width="82%"></div></div></div><div class="skill-row"><div class="skill-head"><strong>PHP</strong><span>78%</span></div><div class="skill-bar"><div class="skill-fill" data-width="78%"></div></div></div></div></article>
          <article class="skill-card glass reveal"><h3>Software Engineering Concepts & Tools</h3><p>Supporting concepts and tools that match software engineer / software developer roles.</p><div class="chip-wrap" style="margin-top: 20px;"><span class="chip">MySQL</span><span class="chip">MongoDB</span><span class="chip">REST APIs</span><span class="chip">Git</span><span class="chip">GitHub</span><span class="chip">VS Code</span><span class="chip">Bootstrap</span><span class="chip">Responsive Web Design</span><span class="chip">UI/UX Design</span><span class="chip">API Integration</span><span class="chip">Database Design</span><span class="chip">DBMS</span><span class="chip">OOP Basics</span><span class="chip">SDLC</span><span class="chip">Debugging</span><span class="chip">Problem Solving</span><span class="chip">Agile Development</span><span class="chip">Microsoft Excel</span></div><div class="skill-group"><div class="skill-row"><div class="skill-head"><strong>Database / DBMS Handling</strong><span>84%</span></div><div class="skill-bar"><div class="skill-fill" data-width="84%"></div></div></div><div class="skill-row"><div class="skill-head"><strong>REST API Integration</strong><span>86%</span></div><div class="skill-bar"><div class="skill-fill" data-width="86%"></div></div></div><div class="skill-row"><div class="skill-head"><strong>Debugging & Problem Solving</strong><span>82%</span></div><div class="skill-bar"><div class="skill-fill" data-width="82%"></div></div></div></div></article>
        </div>
      </div>
    </section>

    <section class="section" id="certifications">
      <div class="container">
        <div class="section-head reveal"><div><span class="eyebrow">Certifications</span><h2>Training that supports my practical development work.</h2></div><p>Certifications add credibility to my technical foundation and show consistent effort to build real skills.</p></div>
        <div class="cert-grid">
		  <article class="cert-card glass reveal">
			<div class="cert-index">03</div>
			<h3>Software Engineering Job Simulation</h3>
			<p>JPMorgan Chase & Co. (via Forage)</p>
			<p class="small">Completed: June 5, 2026</p>
			<p class="small">Skills: Kafka Integration, H2 Integration, REST API Development</p>
			<p class="small">Verification Code: F64oLkWCNzpM7hBJm</p>
		  </article>
          <article class="cert-card glass reveal">
			<div class="cert-index">01</div>
			<h3>Full Stack Developer – I</h3>
			<p>SIMTA (ISO 9001:2015 Certified)</p>
			<p class="small">Year: 2024</p>
			<p class="small">Certificate No: 2221945</p>
		  </article>
          <article class="cert-card glass reveal">
			<div class="cert-index">02</div>
			<h3>Full Stack Development</h3>
			<p>SIMTA (ISO 9001:2015 Certified)</p>
			<p class="small">Year: 2025</p>
			<p class="small">Focused training in modern development workflow and implementation.</p>
		  </article>
          <article class="cert-card glass reveal">
			<div class="cert-index">03</div>
			<h3>Data Analysis Using Excel – Workshop</h3>
			<p>SIMTA (ISO 9001:2015 Certified)</p>
			<p class="small">Year: 2023</p>
			<p class="small">Certificate No: SIM/2023/1/1668</p>
		  </article>
        </div>
      </div>
    </section>

    <section class="section" id="journey">
      <div class="container">
        <div class="section-head reveal"><div><span class="eyebrow">Education & strengths</span><h2>Academic background backed by practical execution.</h2></div><p>Quick overview of education, strengths, and the kind of team member I can be.</p></div>
        <div class="journey-grid">
          <article class="education-card glass reveal"><h3>Bachelor of Computer Applications (BCA)</h3><div class="edu-meta"><span>Synetic Business School</span><span>June 2022 – July 2025</span><span>Computer and Information Sciences</span></div><p>My BCA built the foundation for software development, programming logic, DBMS concepts, and computer application skills that support software engineering work.</p></article>
          <article class="education-card glass reveal"><h3>Strengths Beyond Tools</h3><ul class="resume-checks"><li>Strong willingness to learn and adapt quickly.</li><li>Comfortable with teamwork, deadlines, and practical implementation.</li><li>Focused on clean code and reliable output.</li><li>Exposure to client-style development and hackathon problem solving.</li></ul></article>
        </div>
      </div>
    </section>

    <section class="section" id="highlights">
      <div class="container">
        <div class="section-head reveal"><div><span class="eyebrow">Highlights</span><h2>Quick reasons to hire me.</h2></div><p>These highlight cards make the value clear at a glance.</p></div>
        <div class="achievement-grid">
          <article class="achievement-card glass reveal"><div class="achievement-icon">⚡</div><strong>Performance Mindset</strong><p>Delivered faster experiences with optimization-focused development and efficient queries.</p></article>
          <article class="achievement-card glass reveal"><div class="achievement-icon">🔗</div><strong>API Ready</strong><p>Comfortable integrating third-party REST APIs and connecting frontend to backend workflows.</p></article>
          <article class="achievement-card glass reveal"><div class="achievement-icon">🤝</div><strong>Team Collaboration</strong><p>Worked successfully in internship environments and competitive hackathons.</p></article>
          <article class="achievement-card glass reveal"><div class="achievement-icon">🚀</div><strong>Growth Driven</strong><p>Looking for opportunities to contribute, learn fast, and grow into a high-impact engineer.</p></article>
        </div>
      </div>
    </section>

    <section class="section" id="resume-section">
      <div class="container">
        <div class="resume-banner glass reveal">
          <div><span class="eyebrow">Resume access</span><h3>Dedicated printable resume page included.</h3><p>Open, download, or share your resume directly from the portfolio.</p><ul class="resume-checks"><li>Printable resume page</li><li>Download-ready link</li><li>Structured for recruiters and interviews</li></ul></div>
          <div class="resume-actions"><a class="btn btn-primary" href="resume.html" target="_blank" rel="noreferrer">View Resume</a><a class="btn btn-secondary" href="resume.html" download="Vivek_Kumar_Upadhyay_Resume.html">Download Resume</a></div>
        </div>
      </div>
    </section>

    <section class="section" id="contact">
      <div class="container">
        <div class="section-head reveal"><div><span class="eyebrow">Contact</span><h2>Let’s connect for software engineering opportunities.</h2></div><p>If you are hiring for a software engineer, software developer, junior developer, or web developer role, I would be excited to connect.</p></div>
        <div class="contact-grid">
          <article class="contact-card glass reveal">
            <h3>Contact Information</h3><p>Reach out for job opportunities, collaborations, or project discussions.</p>
            <div class="contact-list">
              <div class="contact-row"><span>Email</span><a href="mailto:vivekkumarupadhyay0123@gmail.com">vivekkumarupadhyay0123@gmail.com</a></div>
              <div class="contact-row"><span>LinkedIn</span><a href="www.linkedin.com/in/vivek-upadhyay-18b97a384" target="_blank" rel="noreferrer">linkedin.com/in/vivek-upadhyay-18b97a384</a></div>
              <div class="contact-row"><span>Location</span><span>Delhi, India </span></div>
            </div>
            <div class="contact-actions" style="margin-top: 20px;"><a class="btn btn-primary" href="mailto:vivekkumarupadhyay0123@gmail.com">Send Email</a><button class="btn btn-secondary" id="copyEmailBtn">Copy Email</button><button class="btn btn-secondary" id="copyLinkedInBtn">Copy LinkedIn</button></div>
          </article>
          
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="container footer-shell">
      <div><strong style="display:block; color: var(--text); margin-bottom: 6px;">Vivek Upadhyay</strong><span>Software Engineer · Delhi,India</span></div>
      <div class="footer-links"><a href="#about">About</a><a href="#projects">Projects</a><a href="resume.html" target="_blank" rel="noreferrer">Resume</a><a href="mailto:vivekkumarupadhyay0123@gmail.com">Email</a></div>
    </div>
  </footer>

  <button class="back-top" id="backTop" aria-label="Back to top">↑</button>
  <div class="toast" id="toast"></div>

  <script>
    (function () {
      const body = document.body;
      const progressBar = document.getElementById('progressBar');
      const typedLine = document.getElementById('typedLine');
      const themeToggle = document.getElementById('themeToggle');
      const menuToggle = document.getElementById('menuToggle');
      const navLinks = document.getElementById('navLinks');
      const navAnchors = Array.from(document.querySelectorAll('.nav-links a'));
      const sections = Array.from(document.querySelectorAll('main section[id]'));
      const revealItems = document.querySelectorAll('.reveal');
      const counters = document.querySelectorAll('[data-counter]');
      const skillCards = document.querySelectorAll('.skill-card');
      const backTop = document.getElementById('backTop');
      const toast = document.getElementById('toast');
      const copyEmailBtn = document.getElementById('copyEmailBtn');
      const copyLinkedInBtn = document.getElementById('copyLinkedInBtn');
      const liveClock = document.getElementById('liveClock');
      const consoleActions = document.getElementById('consoleActions');
      const consoleOutput = document.getElementById('consoleOutput');
      const tiltCards = document.querySelectorAll('[data-tilt-card]');

      const consoleData = {
        summary: [
          'Software Engineer with internship experience in React.js, Node.js, PHP, MySQL, and MongoDB.',
          'Focused on clean code, debugging, scalable web applications, REST API integration, database handling, and responsive UI development.',
          'Actively looking for an entry-level or junior software engineer / software developer role where I can contribute and grow.'
        ],
        experience: [
          'Web Developer Intern at HB Infotech Solutions from July 2025 to December 2025.',
          'Improved page load performance by approximately 30% using component optimization and better queries.',
          'Integrated APIs and supported data flow across 5+ modules with MySQL and MongoDB.'
        ],
        skills: [
          'Languages / Web: JavaScript, HTML5, CSS3, PHP.',
          'Frameworks / Backend: React.js, Node.js, Express.js, REST APIs, Bootstrap.',
          'Databases / Concepts / Tools: MySQL, MongoDB, DBMS, OOP basics, SDLC, Git, GitHub, VS Code, Excel.'
        ],
        contact: [
          'Email: vivekkumarupadhyay0123@gmail.com',
          'LinkedIn:www.linkedin.com/in/vivek-upadhyay-18b97a384',
          'Location: Delhi, India'
        ]
      };

      function safeLocalStorageGet(key) { try { return localStorage.getItem(key); } catch (error) { return null; } }
      function safeLocalStorageSet(key, value) { try { localStorage.setItem(key, value); } catch (error) {} }

      const savedTheme = safeLocalStorageGet('vivek-premium-theme');
      if (savedTheme === 'light') { body.classList.add('light'); themeToggle.textContent = '☀'; }

      themeToggle.addEventListener('click', function () {
        body.classList.toggle('light');
        const isLight = body.classList.contains('light');
        themeToggle.textContent = isLight ? '☀' : '☾';
        safeLocalStorageSet('vivek-premium-theme', isLight ? 'light' : 'dark');
      });

      if (menuToggle) {
        menuToggle.addEventListener('click', function () {
          const open = navLinks.classList.toggle('open');
          menuToggle.setAttribute('aria-expanded', String(open));
          menuToggle.textContent = open ? '✕' : '☰';
        });
      }

      navAnchors.forEach(function (anchor) {
        anchor.addEventListener('click', function () {
          navLinks.classList.remove('open');
          if (menuToggle) { menuToggle.textContent = '☰'; menuToggle.setAttribute('aria-expanded', 'false'); }
        });
      });

      const roles = ['Software Engineer', 'Software Developer', 'Web Application Developer', 'API & Database Integration Developer'];
      let roleIndex = 0, charIndex = 0, isDeleting = false;
      function typeWriter() {
        const current = roles[roleIndex];
        if (!isDeleting) {
          charIndex += 1;
          typedLine.textContent = current.slice(0, charIndex);
          if (charIndex === current.length) { isDeleting = true; setTimeout(typeWriter, 1200); return; }
        } else {
          charIndex -= 1;
          typedLine.textContent = current.slice(0, charIndex);
          if (charIndex === 0) { isDeleting = false; roleIndex = (roleIndex + 1) % roles.length; }
        }
        setTimeout(typeWriter, isDeleting ? 45 : 72);
      }
      typeWriter();

      function updateClock() {
        if (!liveClock) return;
        try {
          liveClock.textContent = new Intl.DateTimeFormat('en-IN', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true, timeZone: 'Asia/Kolkata' }).format(new Date()) + ' IST';
        } catch (error) { liveClock.textContent = new Date().toLocaleTimeString() + ' IST'; }
      }
      updateClock(); setInterval(updateClock, 1000);

      if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) { if (entry.isIntersecting) entry.target.classList.add('visible'); });
        }, { threshold: 0.12 });
        revealItems.forEach(function (item) { revealObserver.observe(item); });

        const counterObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const target = Number(el.getAttribute('data-counter')) || 0;
            const suffix = el.getAttribute('data-suffix') || '';
            let current = 0;
            const steps = 30;
            const increment = Math.max(1, Math.ceil(target / steps));
            const timer = setInterval(function () {
              current += increment;
              if (current >= target) { current = target; clearInterval(timer); }
              el.textContent = current + suffix;
            }, 42);
            counterObserver.unobserve(el);
          });
        }, { threshold: 0.6 });
        counters.forEach(function (counter) { counterObserver.observe(counter); });

        const skillsObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            entry.target.querySelectorAll('.skill-fill').forEach(function (fill) { fill.style.width = fill.getAttribute('data-width') || '0%'; });
            skillsObserver.unobserve(entry.target);
          });
        }, { threshold: 0.35 });
        skillCards.forEach(function (card) { skillsObserver.observe(card); });
      } else {
        revealItems.forEach(function (item) { item.classList.add('visible'); });
        document.querySelectorAll('.skill-fill').forEach(function (fill) { fill.style.width = fill.getAttribute('data-width') || '0%'; });
        counters.forEach(function (el) { el.textContent = (el.getAttribute('data-counter') || '0') + (el.getAttribute('data-suffix') || ''); });
      }

      function onScroll() {
        const scrollTop = window.scrollY;
        const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
        progressBar.style.width = (maxScroll > 0 ? (scrollTop / maxScroll) * 100 : 0) + '%';
        backTop.classList.toggle('show', scrollTop > 480);
        let currentSection = '';
        sections.forEach(function (section) { if (scrollTop >= section.offsetTop - 160) currentSection = section.id; });
        navAnchors.forEach(function (anchor) { anchor.classList.toggle('active', anchor.getAttribute('href') === '#' + currentSection); });
      }
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();

      backTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

      function showToast(message) {
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(showToast.timer);
        showToast.timer = setTimeout(function () { toast.classList.remove('show'); }, 2200);
      }
      async function copyText(value, successMessage) {
        try { await navigator.clipboard.writeText(value); showToast(successMessage); }
        catch (error) {
          const temp = document.createElement('textarea');
          temp.value = value;
          document.body.appendChild(temp);
          temp.select();
          try { document.execCommand('copy'); showToast(successMessage); } catch (innerError) { showToast('Copy not supported in this preview.'); }
          document.body.removeChild(temp);
        }
      }
      if (copyEmailBtn) copyEmailBtn.addEventListener('click', function () { copyText('vivekkumarupadhyay0123@gmail.com', 'Email copied successfully!'); });
      if (copyLinkedInBtn) copyLinkedInBtn.addEventListener('click', function () { copyText('www.linkedin.com/in/vivek-upadhyay-18b97a384', 'LinkedIn URL copied successfully!'); });

      if (consoleActions && consoleOutput) {
        consoleActions.addEventListener('click', function (event) {
          const button = event.target.closest('[data-console]');
          if (!button) return;
          const key = button.getAttribute('data-console');
          const lines = consoleData[key] || [];
          consoleActions.querySelectorAll('[data-console]').forEach(function (item) { item.classList.toggle('active', item === button); });
          consoleOutput.innerHTML = lines.map(function (line) {
            return '<li>' + line.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</li>';
          }).join('');
        });
      }

      tiltCards.forEach(function (card) {
        function resetTilt() {
          card.style.setProperty('--rotateX', '0deg');
          card.style.setProperty('--rotateY', '0deg');
          card.style.setProperty('--pointerX', '50%');
          card.style.setProperty('--pointerY', '50%');
        }
        resetTilt();
        card.addEventListener('mousemove', function (event) {
          if (window.innerWidth < 900) return;
          const rect = card.getBoundingClientRect();
          const px = ((event.clientX - rect.left) / rect.width) * 100;
          const py = ((event.clientY - rect.top) / rect.height) * 100;
          const rotateY = ((px - 50) / 50) * 8;
          const rotateX = -((py - 50) / 50) * 8;
          card.style.setProperty('--rotateX', rotateX.toFixed(2) + 'deg');
          card.style.setProperty('--rotateY', rotateY.toFixed(2) + 'deg');
          card.style.setProperty('--pointerX', px.toFixed(2) + '%');
          card.style.setProperty('--pointerY', py.toFixed(2) + '%');
        });
        card.addEventListener('mouseleave', resetTilt);
      });

      const canvas = document.getElementById('particleCanvas');
      const ctx = canvas ? canvas.getContext('2d') : null;
      let particles = [];
      let animationId = null;
      function resizeCanvas() {
        if (!canvas || !ctx) return;
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = window.innerWidth * ratio;
        canvas.height = window.innerHeight * ratio;
        canvas.style.width = window.innerWidth + 'px';
        canvas.style.height = window.innerHeight + 'px';
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        const count = window.innerWidth < 700 ? 26 : 48;
        particles = Array.from({ length: count }, function () {
          return { x: Math.random() * window.innerWidth, y: Math.random() * window.innerHeight, vx: (Math.random() - 0.5) * 0.45, vy: (Math.random() - 0.5) * 0.45, size: Math.random() * 2 + 1 };
        });
      }
      function drawParticles() {
        if (!ctx || !canvas) return;
        ctx.clearRect(0, 0, window.innerWidth, window.innerHeight);
        const isLight = body.classList.contains('light');
        const particleColor = isLight ? 'rgba(55,65,81,0.32)' : 'rgba(215,228,255,0.42)';
        const lineColor = isLight ? 'rgba(55,65,81,0.10)' : 'rgba(215,228,255,0.10)';
        particles.forEach(function (particle, index) {
          particle.x += particle.vx; particle.y += particle.vy;
          if (particle.x <= 0 || particle.x >= window.innerWidth) particle.vx *= -1;
          if (particle.y <= 0 || particle.y >= window.innerHeight) particle.vy *= -1;
          ctx.beginPath(); ctx.arc(particle.x, particle.y, particle.size, 0, Math.PI * 2); ctx.fillStyle = particleColor; ctx.fill();
          for (let i = index + 1; i < particles.length; i += 1) {
            const other = particles[i];
            const dx = particle.x - other.x, dy = particle.y - other.y;
            const distance = Math.sqrt(dx * dx + dy * dy);
            if (distance < 120) { ctx.beginPath(); ctx.moveTo(particle.x, particle.y); ctx.lineTo(other.x, other.y); ctx.strokeStyle = lineColor; ctx.lineWidth = 1; ctx.stroke(); }
          }
        });
        animationId = requestAnimationFrame(drawParticles);
      }
      const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (!reducedMotion && ctx) { resizeCanvas(); drawParticles(); window.addEventListener('resize', resizeCanvas); }
      else if (canvas) { canvas.style.display = 'none'; }
      window.addEventListener('beforeunload', function () { if (animationId) cancelAnimationFrame(animationId); });
    })();
  </script>
</body>
</html>
