<?php
// PHP entry point for the landing page
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ProfitMatrix AI — AI Trading, On Autopilot</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <nav class="site-nav">
    <div class="container nav-inner">
      <a class="brand" href="#">
        <img class="brand-mark" src="logo.png" alt="ProfitMatrix AI logo">
        <span>ProfitMatrix AI</span>
      </a>
    </div>
  </nav>

  <div class="mobile-cta-bar">
    <a class="button button-primary button-glow" href="https://thedinator.com/tracker/spots/redirect/SK4GHKSd?pixel=<?= htmlspecialchars($_GET['pixel'] ?? '') ?>&fbclid=<?= htmlspecialchars($_GET['fbclid'] ?? '') ?>&campaign_id=<?= htmlspecialchars($_GET['campaign_id'] ?? '') ?>&adset_id=<?= htmlspecialchars($_GET['adset_id'] ?? '') ?>&ad_id=<?= htmlspecialchars($_GET['ad_id'] ?? '') ?>&campaign_name=<?= htmlspecialchars($_GET['campaign_name'] ?? '') ?>&adset_name=<?= htmlspecialchars($_GET['adset_name'] ?? '') ?>&ad_name=<?= htmlspecialchars($_GET['ad_name'] ?? '') ?>&placement=<?= htmlspecialchars($_GET['placement'] ?? '') ?>&site_source_name=<?= htmlspecialchars($_GET['site_source_name'] ?? '') ?>&b=<?= htmlspecialchars($_GET['b'] ?? '') ?>">JOIN THE FREE TELEGRAM CHANNEL</a>
  </div>

  <main>
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-headline">
          <p class="eyebrow">Free access closes when today's spots fill</p>
          <h1>Let an <span>AI trading system</span> watch the market so you don't have to</h1>
        </div>
        <div class="hero-visual">
          <img src="img.jpeg" alt="ProfitMatrix AI trading image">
        </div>
        <div class="hero-cta">
          <div class="hero-actions">
            <a class="button button-primary button-glow" href="https://thedinator.com/tracker/spots/redirect/SK4GHKSd?pixel=<?= htmlspecialchars($_GET['pixel'] ?? '') ?>&fbclid=<?= htmlspecialchars($_GET['fbclid'] ?? '') ?>&campaign_id=<?= htmlspecialchars($_GET['campaign_id'] ?? '') ?>&adset_id=<?= htmlspecialchars($_GET['adset_id'] ?? '') ?>&ad_id=<?= htmlspecialchars($_GET['ad_id'] ?? '') ?>&campaign_name=<?= htmlspecialchars($_GET['campaign_name'] ?? '') ?>&adset_name=<?= htmlspecialchars($_GET['adset_name'] ?? '') ?>&ad_name=<?= htmlspecialchars($_GET['ad_name'] ?? '') ?>&placement=<?= htmlspecialchars($_GET['placement'] ?? '') ?>&site_source_name=<?= htmlspecialchars($_GET['site_source_name'] ?? '') ?>&b=<?= htmlspecialchars($_GET['b'] ?? '') ?>">Claim Free Access Now →</a>
            <p class="hero-note">No credit card required · Setup in minutes · Cancel anytime</p>
          </div>
        </div>

     

            <p class="hero-note">No credit card required · Setup in minutes · Cancel anytime</p>
          </div>
        </div>
      </div>
    </section>

    <section class="stats-row">
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">👥</div>
          <p class="stat-value">12K+</p>
          <div class="stat-divider"></div>
          <p class="stat-label">Active Users</p>
          <p class="stat-description">Joined our platform</p>
        </div>

        <div class="stat-card stat-card-featured">
          <div class="stat-icon">📈</div>
          <p class="stat-value">98%</p>
          <div class="stat-divider"></div>
          <p class="stat-label">Win Rate</p>
          <p class="stat-description">Your performance</p>
        </div>

        <div class="stat-card">
          <div class="stat-icon">⚡</div>
          <p class="stat-value">24/7</p>
          <div class="stat-divider"></div>
          <p class="stat-label">Auto Trading</p>
          <p class="stat-description">Never miss a trade</p>
        </div>

        <div class="stat-card">
          <div class="stat-icon">⭐</div>
          <p class="stat-value">4.2</p>
          <div class="stat-divider"></div>
          <p class="stat-label">Avg. Rating</p>
          <p class="stat-description">User satisfaction</p>
        </div>

        <!-- duplicate set for seamless loop -->
        <div class="stat-card">
          <div class="stat-icon">👥</div>
          <p class="stat-value">12K+</p>
          <div class="stat-divider"></div>
          <p class="stat-label">Active Users</p>
          <p class="stat-description">Joined our platform</p>
        </div>

        <div class="stat-card stat-card-featured">
          <div class="stat-icon">📈</div>
          <p class="stat-value">72%</p>
          <div class="stat-divider"></div>
          <p class="stat-label">Win Rate</p>
          <p class="stat-description">Your performance</p>
        </div>

        <div class="stat-card">
          <div class="stat-icon">⚡</div>
          <p class="stat-value">24/7</p>
          <div class="stat-divider"></div>
          <p class="stat-label">Auto Trading</p>
          <p class="stat-description">Never miss a trade</p>
        </div>

        <div class="stat-card">
          <div class="stat-icon">⭐</div>
          <p class="stat-value">4.2</p>
          <div class="stat-divider"></div>
          <p class="stat-label">Avg. Rating</p>
          <p class="stat-description">User satisfaction</p>
        </div>
      </div>
    </section>

    <section class="offer-section">
      <div class="container offer-card">
        <div class="offer-copy">
          <h2>Get Access for $0</h2>
          <p>Free onboarding closes once today's allocation is filled — claim your spot before it's gone.</p>
        </div>
        <div class="offer-list">
          <p>✓ 3 Months Free</p>
          <p>✓ No Credit Card</p>
          <p>✓ Setup in Minutes</p>
          <p>✓ Works on Autopilot</p>
          <p>✓ Cancel Anytime</p>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms</a>
        <a href="#">Risk Disclaimer</a>
        <a href="#">Educational Purpose</a>
      </div>
      <div class="footer-copy">
        <p>Risk Disclaimer: Trading financial instruments carries a high level of risk and may not be suitable for all investors. Past performance is not indicative of future results. Only invest what you can afford to lose.</p>
        <p>Educational Purpose: All content provided is for educational purposes only and does not constitute financial, investment, or trading advice.</p>
        <p>© 2026 ProfitMatrix AI. All rights reserved.</p>
      </div>
    </div>
  </footer>
</body>
</html>