#!/usr/bin/env python3
"""Rebrand vendored Bexon HTML pages to Takmetra (brief TKM-WEB-2026-001)."""

from __future__ import annotations

import re
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1] / "public" / "site"

BRAND_LINK = (
    '  <link rel="stylesheet" href="assets/css/takmetra-brand.css">\n'
    '  <link rel="preconnect" href="https://fonts.googleapis.com">\n'
)

COOKIE = """
  <div class="cookie-banner" id="cookie-banner" role="dialog" aria-label="Cookie consent">
    <p>We use essential cookies and, with your consent, analytics. See our <a href="privacy-policy.html">Privacy policy</a>.</p>
    <div class="cookie-actions">
      <button type="button" data-cookie="accept">Accept</button>
      <button type="button" data-cookie="reject">Reject</button>
      <button type="button" data-cookie="settings">Settings</button>
    </div>
  </div>
  <script>
    (function () {
      var b = document.getElementById('cookie-banner');
      if (!b) return;
      if (localStorage.getItem('takmetra-cookie')) { b.hidden = true; return; }
      b.addEventListener('click', function (e) {
        var t = e.target.getAttribute('data-cookie');
        if (!t) return;
        if (t === 'settings') { location.href = 'privacy-policy.html'; return; }
        localStorage.setItem('takmetra-cookie', t);
        b.hidden = true;
      });
    })();
  </script>
"""

TAKMETRA_NAV = """
                <ul>
                  <li class="current-menu-item"><a href="index.html">Home</a></li>
                  <li><a href="about.html">About</a></li>
                  <li class="has-dropdown"><a href="service.html">Services</a>
                    <ul class="sub-menu">
                      <li><a href="service-data-science.html">Data Science &amp; Analytics</a></li>
                      <li><a href="service-research.html">Research &amp; Policy Advisory</a></li>
                      <li><a href="service-training.html">Education &amp; Training</a></li>
                      <li><a href="service-business.html">Business Development Solutions</a></li>
                    </ul>
                  </li>
                  <li><a href="blog-grid.html">Insights</a></li>
                  <li><a href="faq.html">FAQ</a></li>
                  <li><a href="contact.html">Contact</a></li>
                </ul>
"""


def strip_section(html: str, start: str, end: str) -> str:
    pattern = re.compile(
        re.escape(start) + r".*?" + re.escape(end),
        re.DOTALL | re.IGNORECASE,
    )
    return pattern.sub("", html)


def replace_first_menu_block(html: str) -> str:
    """Replace each <ul> that is a primary header menu (has Home + Contact)."""

    def repl(match: re.Match[str]) -> str:
        block = match.group(0)
        if "Portfolio" in block and "Services" in block and "Contact" in block:
            return TAKMETRA_NAV
        return block

    # Header menus are large; match ul containing current-menu-ancestor Home
    return re.sub(
        r"<ul>\s*<li class=\"has-dropdown(?: current-menu-ancestor)?\"><a href=\"index\.html\">Home</a>.*?</ul>\s*(?=</div>|</nav>|<div class=\"menu-button)",
        TAKMETRA_NAV,
        html,
        flags=re.DOTALL,
    )


def global_scrub(html: str) -> str:
    reps = [
        ("Bexon - Corporate Business HTML Template", "Takmetra | Data, Research & Training Consultancy, Accra"),
        ("Bexon", "Takmetra"),
        ("bexon.com", "takmetra.com"),
        ("info@takmetra.com", "info@takmetra.com"),
        ("support@takmetra.com", "info@takmetra.com"),
        ("Guy Hawkins", "Takmetra Team"),
        ("Ralph Edwards", "Takmetra Team"),
        ("Devon Lane", "Takmetra Team"),
        ("+1 (009) 544-7818", "+233 XX XXX XXXX"),
        ("1-888-452-1505", "+233 XX XXX XXXX"),
        ("808-909-1313", "+233 XX XXX XXXX"),
        ("993 Renner Burg, West Rond, MT 94251-030", "Accra, Ghana"),
        ("Mon-Fri 10am-10pm", "Mon–Fri, 08:30–17:00 GMT"),
        ("Get Started", "Start a conversation"),
        ("Let's talk", "Let’s talk"),
        ("blog.html", "blog-grid.html"),
        ("portfolio.html", "about.html"),
        ("terms-and-conditions.html", "privacy-policy.html"),
    ]
    for a, b in reps:
        html = html.replace(a, b)
    return html


def inject_head(html: str) -> str:
    if "takmetra-brand.css" in html:
        return html
    html = html.replace(
        '<link rel="stylesheet" href="assets/css/main.css">',
        '<link rel="stylesheet" href="assets/css/main.css">\n' + BRAND_LINK,
    )
    # meta description if empty
    html = html.replace(
        '<meta name="description" content="">',
        '<meta name="description" content="Takmetra turns data, research and technology into practical decisions, stronger systems and sustainable growth. Based in Accra, Ghana.">',
    )
    return html


def inject_cookie(html: str) -> str:
    if "cookie-banner" in html:
        return html
    if "</body>" in html:
        return html.replace("</body>", COOKIE + "\n</body>")
    return html


def hide_phase2(html: str) -> str:
    html = strip_section(html, "<!-- start: Project Section -->", "<!-- end: Project Section -->")
    html = strip_section(html, "<!-- start: Award Section -->", "<!-- end: Award Section -->")
    html = strip_section(html, "<!-- start: Testimonial Section -->", "<!-- end: Testimonial Section -->")
    # Remove youtube play buttons
    html = re.sub(
        r'<a class="h6-hero-card-video video-popup"[^>]*>.*?</a>',
        "",
        html,
        flags=re.DOTALL,
    )
    # Remove 100+ happy customers style badges if present
    html = re.sub(
        r"We have 100\+ happy customer\.?",
        "",
        html,
        flags=re.IGNORECASE,
    )
    return html


def home_content(html: str) -> str:
    html = html.replace(
        "Innovative Solutions for a Brighter Future of Business.",
        "Turning evidence into decisions, systems and capability.",
    )
    html = html.replace("Since 2008", "Founded in Accra, 2026")
    html = html.replace(
        "Recognized by industry leaders, of our award-winning team has a\n                      proven\n                      record of delivering excellence across projects.",
        "A consulting and technology firm built by practitioners in data science, research and training.",
    )
    html = html.replace(
        "Business Strategies\n                                  Development",
        "Data Science &amp; Analytics",
    )
    html = html.replace(
        "Customer Experience\n                                  Solutions",
        "Research &amp; Policy Advisory",
    )
    html = html.replace(
        "Sustainability and ESG\n                                  Consulting",
        "Education &amp; Training",
    )
    html = html.replace("Choose the\n                    Best", "Why Takmetra")
    html = html.replace(
        "Empowering Business with Expertise.",
        "Evidence you can act on.",
    )
    html = html.replace("Innovative Solutions", "Evidence-led")
    html = html.replace(
        "We stay ahead of the curve, leveraging cutting-edge technologies and strategies to\n                      keep\n                      you competitive in a marketplace.",
        "Recommendations start with data and research, with methods and sources shown.",
    )
    html = html.replace("Award-Winning Expertise", "Context-aware")
    html = html.replace(
        "Recognized by industry leaders, our award-winning team has a proven record of\n                      delivering\n                      excellence across projects.",
        "Solutions reflect your sector, country and capacity — not a generic playbook.",
    )
    html = html.replace("Dedicated Support", "Capacity-building")
    html = html.replace(
        "Our team is always available to address your concerns, providing quick and effective\n                      solution to keep your business.",
        "We transfer skills so your team can use, update and own what we build.",
    )
    html = html.replace("OUR\n                      COMPANY", "Who we are")
    html = html.replace(
        "Innovating Today for Build Smarter, Stronger, and More Successful.",
        "Where data, decisions and development meet.",
    )
    html = html.replace(
        "Our approach to customer experience is\n                      comprehensive\n                      and data-driven. We begin by\n                      assessing your current customer touchpoints, our identifying areas for improvement, and using\n                      insights\n                      to develop.",
        "Takmetra helps governments, development partners and businesses decide better. We combine data science, applied research, digital solutions and training — and we leave client teams stronger than we found them.",
    )
    # Counters → 4 and 6
    html = re.sub(
        r'data-count="20"',
        'data-count="4"',
        html,
        count=1,
    )
    html = html.replace(
        '<span class="count-plus">M</span>',
        "<span class=\"count-plus\"></span>",
        1,
    )
    html = html.replace(
        "Reach Worldwide empower dreams everywhere.",
        "Capability areas under one roof.",
        1,
    )
    html = re.sub(
        r'data-count="8\.5"',
        'data-count="6"',
        html,
        count=1,
    )
    html = html.replace(
        "Faster Growth starts smart solutions today.",
        "Client groups, from ministries to start-ups.",
        1,
    )
    # Process / marquee / blog headings
    html = html.replace("Discovery & Planning", "Diagnose")
    html = html.replace("Execution & Delivery", "Analyse")
    html = html.replace("Review & Support", "Design")
    html = html.replace("Our Process", "How we work")
    html = html.replace(
        "Seamless Process and Great Results.",
        "Diagnose, analyse, design, enable.",
    )
    return html


def process_file(path: Path) -> None:
    html = path.read_text(encoding="utf-8", errors="ignore")
    html = inject_head(html)
    html = hide_phase2(html)
    html = replace_first_menu_block(html)
    # second header clone
    html = replace_first_menu_block(html)
    if path.name == "index.html":
        html = home_content(html)
    html = global_scrub(html)
    html = inject_cookie(html)
    # Fix accidental double Takmetra from Bexon→Takmetra on already Takmetra strings
    html = html.replace("Takmetra Team Team", "Takmetra Team")
    path.write_text(html, encoding="utf-8")
    print(f"updated {path.name}")


def main() -> None:
    for path in sorted(ROOT.glob("*.html")):
        process_file(path)
    # privacy alias
    terms = ROOT / "terms-and-conditions.html"
    privacy = ROOT / "privacy-policy.html"
    if terms.exists() and not privacy.exists():
        privacy.write_text(terms.read_text(encoding="utf-8", errors="ignore"), encoding="utf-8")
        print("copied privacy-policy.html")
    # rename error → use as 404
    print("done")


if __name__ == "__main__":
    main()
