<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AREvents — Legal & Policy Pages</title>
  <meta name="description" content="AREvents Terms & Conditions, Privacy Policy, Refund Policy, Cancellation, and Accepted Payment Brands." />
  <style>
    :root{
      --bg: #0f172a; /* slate-900 */
      --card: #111827; /* gray-900 */
      --muted: #94a3b8; /* slate-400 */
      --text: #e5e7eb; /* gray-200 */
      --accent: #22c55e; /* green-500 */
      --accent-2: #f59e0b; /* amber-500 */
      --border: #1f2937; /* gray-800 */
      --chip: #0b1220; /* deep step */
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, "Helvetica Neue", Noto Sans, "Apple Color Emoji","Segoe UI Emoji";
      background: radial-gradient(1200px 800px at 10% -10%, rgba(37,99,235,.18), transparent),
                  radial-gradient(1000px 600px at 110% 10%, rgba(16,185,129,.15), transparent),
                  var(--bg);
      color:var(--text);
      line-height:1.6;
    }
    .wrap{display:grid; grid-template-columns: 280px 1fr; min-height:100vh}
    aside{
      border-right:1px solid var(--border);
      background: linear-gradient(180deg, rgba(17,24,39,.65), rgba(17,24,39,.35));
      backdrop-filter: blur(6px);
      position:sticky; top:0; height:100vh; padding:24px; overflow:auto;
    }
    main{padding:32px; max-width:1100px}
    h1{font-size:clamp(24px,2.4vw,36px); margin:0 0 6px 0}
    .subtitle{color:var(--muted); font-size:14px; margin-bottom:20px}
    nav a{
      display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:12px; text-decoration:none; color:var(--text);
      border:1px solid transparent; transition:.2s ease; font-weight:550; font-size:14px;
    }
    nav a:hover{background:rgba(34,197,94,.08); border-color:rgba(34,197,94,.25)}
    nav a.active{background:rgba(34,197,94,.12); border-color:rgba(34,197,94,.35)}
    nav .badge{margin-left:auto; font-size:10px; background:var(--chip); border:1px solid var(--border); padding:2px 6px; border-radius:999px; color:var(--muted)}
    section{background:linear-gradient(180deg, rgba(17,24,39,.8), rgba(17,24,39,.6)); border:1px solid var(--border); border-radius:18px; padding:24px; margin:0 0 28px 0}
    section h2{margin:0 0 8px 0; font-size:clamp(18px,2vw,26px)}
    section p, section li{color:#cbd5e1}
    .muted{color:var(--muted)}
    .grid{display:grid; gap:16px}
    .grid.two{grid-template-columns:repeat(2,minmax(0,1fr))}
    .grid.three{grid-template-columns:repeat(3,minmax(0,1fr))}
    .callout{
      border:1px dashed rgba(245,158,11,.5); border-radius:14px; padding:12px 14px; background: rgba(245,158,11,.06); color:#fde68a; font-size:13px
    }
    .list{margin:10px 0 0 0}
    .list li{margin:6px 0}
    .chip{display:inline-block; padding:4px 10px; border-radius:999px; border:1px solid var(--border); background:var(--chip); font-size:12px; color:var(--muted)}
    .price-table{width:100%; border-collapse:collapse; border:1px solid var(--border); border-radius:14px; overflow:hidden}
    .price-table th, .price-table td{padding:12px 14px; border-bottom:1px solid var(--border); text-align:left}
    .price-table th{background:#0b1220; color:#cbd5e1}
    .brand-row{display:flex; gap:16px; align-items:center}
    .brand{
      display:flex; align-items:center; justify-content:center;
      height:40px; padding:8px 14px; border-radius:12px; background:#0b1220; border:1px solid var(--border)
    }
    footer{border-top:1px solid var(--border); padding:20px 32px; color:var(--muted); font-size:13px}
    .updated{font-size:12px; color:var(--muted)}
    .topbar{display:flex; align-items:center; justify-content:space-between; margin-bottom:18px}
    .logo{display:flex; align-items:center; gap:10px}
    .dot{width:10px; height:10px; background:var(--accent); border-radius:50%}
    .btn-print{appearance:none; border:1px solid var(--border); background:var(--chip); color:var(--text); padding:8px 12px; border-radius:10px; cursor:pointer}
    .btn-print:hover{border-color:rgba(34,197,94,.45)}

    @media (max-width: 960px){
      .wrap{grid-template-columns:1fr}
      aside{position:relative; height:auto}
    }

    /* Print */
    @media print{
      body{background:#fff; color:#000}
      aside{display:none}
      section{background:#fff; border-color:#ddd}
      .btn-print{display:none}
      a[href]:after{content:""}
    }
  </style>
  <script>
    // Simple scrollspy + active state
    document.addEventListener('DOMContentLoaded', () => {
      const links = document.querySelectorAll('nav a');
      const sections = [...document.querySelectorAll('section')];
      const activate = (id) => {
        links.forEach(a=>a.classList.toggle('active', a.getAttribute('href') === `#${id}`));
      };
      const observer = new IntersectionObserver(entries => {
        entries.forEach(e => { if(e.isIntersecting){ activate(e.target.id); }});
      }, {rootMargin: '-40% 0px -55% 0px', threshold: 0});
      sections.forEach(s => observer.observe(s));
    });
    function printPage(){ window.print(); }
  </script>
</head>
<body>
  <div class="wrap">
    <aside>
      <div class="logo"><span class="dot" aria-hidden></span><strong>AREvents</strong></div>
      <p class="subtitle">Legal & Policy Center</p>
      <nav>
        <a href="#terms">Terms & Conditions <span class="badge">T&C</span></a>
        <a href="#privacy">Privacy Policy <span class="badge">Privacy</span></a>
        <a href="#refunds">Refund Policy <span class="badge">Refunds</span></a>
        <a href="#cancellation">Cancellation Policy <span class="badge">Booking</span></a>
        <a href="#payments">Payment Brands <span class="badge">Cards</span></a>
      </nav>
    </aside>

    <main>
      <div class="topbar">
        <div>
          <h1>AREvents — Legal & Policy Pages</h1>
          <div class="updated">Last updated: 25 August 2025 (Amman, Jordan)</div>
        </div>
      </div>

      <section id="terms">
        <h2>1) Terms & Conditions</h2>
        <p>Welcome to AREvents. By accessing or using our website or mobile app, you agree to these Terms & Conditions.</p>
        <ul class="list">
          <li><strong>General.</strong> AREvents is an online platform for booking event tickets, party reservations, and related merchandise/services.</li>
          <li><strong>Eligibility.</strong> You confirm you are 18+ or using the service with parental/guardian consent.</li>
          <li><strong>Services.</strong> All bookings are subject to availability and organizer confirmation. Some events may have additional terms.</li>
          <li><strong>Payments.</strong> Secure online payments are accepted in Jordanian Dinar (JOD) via Visa and MasterCard. You must be authorized to use the payment method.</li>
          <li><strong>User Conduct.</strong> You agree not to misuse the platform, submit false information, or attempt unauthorized access.</li>
          <li><strong>Liability.</strong> AREvents is not liable for cancellations or changes made by event organizers or third-party providers.</li>
          <li><strong>Governing Law.</strong> These Terms are governed by the laws of the Hashemite Kingdom of Jordan. Venue: Amman courts.</li>
          <li><strong>Contact.</strong> For support: <span class="chip">areventsapp@gmail.com</span></li>
        </ul>
      </section>

      <section id="privacy">
        <h2>2) Privacy Policy</h2>
        <div class="grid two">
          <div>
            <p><strong>Information We Collect</strong></p>
            <ul class="list">
              <li>Account details: name, email, phone, address.</li>
              <li>Booking & order details, preferences, and support requests.</li>
              <li>Payment data handled by our PCI-DSS compliant gateway (we do not store full card numbers).</li>
              <li>Usage data: device info, cookies, and analytics to improve our services.</li>
            </ul>
          </div>
          <div>
            <p><strong>How We Use Your Data</strong></p>
            <ul class="list">
              <li>Process bookings, deliver tickets/merchandise, and provide customer support.</li>
              <li>Verify payments, prevent fraud, and ensure platform security.</li>
              <li>Send service notifications; marketing only with your consent (opt-out anytime).</li>
            </ul>
          </div>
        </div>
        <p><strong>Sharing.</strong> We share personal data only with necessary providers (payment gateway, logistics) or when required by law.</p>
        <p><strong>Security.</strong> We use SSL/TLS and industry practices to protect data. Access is limited to authorized personnel.</p>
        <p><strong>Your Rights.</strong> You can request access, correction, or deletion of your personal data by contacting us.</p>
      </section>

      <section id="refunds">
        <h2>3) Refund Policy</h2>
        <ul class="list">
          <li><strong>Event Cancellations.</strong> Full or partial refunds are issued if an event is canceled by the organizer.</li>
          <li><strong>Customer Requests.</strong> You may request a refund up to <strong>48 hours</strong> before the event start time; approval may depend on the organizer’s policy.</li>
          <li><strong>Method & Timeline.</strong> Approved refunds are processed to the original payment method within <strong>7–14 business days</strong>. Processing times depend on your bank.</li>
          <li><strong>Fees.</strong> Service/transaction fees and used portions of services are non-refundable unless required by law.</li>
        </ul>
      </section>

      <section id="cancellation">
        <h2>4) Cancellation Policy</h2>
        <ul class="list">
          <li><strong>Customer Cancellations.</strong> Free cancellation up to <strong>48 hours</strong> before the event/service time. After that, bookings are non-cancellable and non-refundable.</li>
          <li><strong>Organizer Changes.</strong> If an event is postponed or materially changed, you may choose a refund or alternative date subject to availability.</li>
          <li><strong>Fraud Prevention.</strong> We may cancel any booking for suspected fraud or policy violations.</li>
        </ul>
      </section>

      <section id="payments">
        <h2>5) Accepted Payment Brands</h2>
        <p>We accept secure online payments via:</p>
        <div class="brand-row">
          <!-- Simple inline SVG badges for brands (no external assets) -->
          <div class="brand" aria-label="Visa">
            <svg width="72" height="24" viewBox="0 0 72 24" role="img" aria-labelledby="visaTitle" xmlns="http://www.w3.org/2000/svg">
              <title id="visaTitle">Visa</title>
              <rect width="72" height="24" rx="6" fill="#0a1020" stroke="#1f2937"/>
              <text x="36" y="16" font-size="14" text-anchor="middle" font-weight="700" fill="#2563eb" font-family="Segoe UI, Arial, sans-serif">VISA</text>
            </svg>
          </div>
          <div class="brand" aria-label="Mastercard">
            <svg width="96" height="24" viewBox="0 0 96 24" role="img" aria-labelledby="mcTitle" xmlns="http://www.w3.org/2000/svg">
              <title id="mcTitle">Mastercard</title>
              <rect width="96" height="24" rx="6" fill="#0a1020" stroke="#1f2937"/>
              <g transform="translate(34,4)">
                <circle cx="8" cy="8" r="8" fill="#ef4444"/>
                <circle cx="16" cy="8" r="8" fill="#f59e0b"/>
              </g>
              <text x="20" y="16" font-size="10" font-weight="700" fill="#e5e7eb" font-family="Segoe UI, Arial, sans-serif">mastercard</text>
            </svg>
          </div>
        </div>
      </section>

    </main>
  </div>

  <footer>
    © <span id="y"></span> AREvents. All rights reserved. &nbsp;·&nbsp; Amman, Jordan
  </footer>

  <script>document.getElementById('y').textContent = new Date().getFullYear();</script>
</body>
</html>
