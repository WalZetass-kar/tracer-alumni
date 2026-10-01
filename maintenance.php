<?php
/**
 * Alumni Portal - Maintenance Page
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pemeliharaan Sistem - Portal Alumni LP3I</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-dark: #0f172a;
      --primary-navy: #1e3a8a;
      --accent-blue: #3b82f6;
      --cyan-glow: #06b6d4;
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
    }

    body {
      font-family: 'Outfit', 'Segoe UI', sans-serif;
      background: radial-gradient(circle at center, var(--primary-navy) 0%, var(--primary-dark) 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--text-main);
      margin: 0;
      padding: 20px;
      overflow: hidden;
      position: relative;
    }

    /* Floating glowing orbs in the background */
    .glow-orb {
      position: absolute;
      border-radius: 50%;
      filter: blur(100px);
      z-index: 0;
      pointer-events: none;
      opacity: 0.15;
    }
    .orb-1 {
      width: 400px; height: 400px;
      background: var(--accent-blue);
      top: -100px; left: -100px;
      animation: floatOrb 10s ease-in-out infinite alternate;
    }
    .orb-2 {
      width: 350px; height: 350px;
      background: var(--cyan-glow);
      bottom: -80px; right: -80px;
      animation: floatOrb 12s ease-in-out infinite alternate-reverse;
    }

    @keyframes floatOrb {
      0% { transform: translateY(0) scale(1); }
      100% { transform: translateY(40px) scale(1.1); }
    }

    .maintenance-container {
      max-width: 600px;
      width: 100%;
      text-align: center;
      z-index: 10;
      position: relative;
      animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Cog Wheels Animation */
    .illustration-box {
      position: relative;
      height: 160px;
      margin-bottom: 35px;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .cog-main {
      font-size: 84px;
      color: var(--cyan-glow);
      animation: spinClockwise 8s linear infinite;
      text-shadow: 0 0 30px rgba(6, 182, 212, 0.4);
    }
    .cog-sub {
      font-size: 48px;
      color: var(--accent-blue);
      position: absolute;
      top: 25px;
      left: calc(50% + 40px);
      animation: spinCounterClockwise 5s linear infinite;
    }
    .cog-tiny {
      font-size: 32px;
      color: #38bdf8;
      position: absolute;
      bottom: 25px;
      right: calc(50% + 45px);
      animation: spinClockwise 4s linear infinite;
    }

    @keyframes spinClockwise {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    @keyframes spinCounterClockwise {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(-360deg); }
    }

    h1 {
      font-size: 36px;
      font-weight: 800;
      letter-spacing: -0.5px;
      margin-bottom: 16px;
      background: linear-gradient(135deg, #ffffff 30%, #93c5fd 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    p {
      font-size: 16px;
      line-height: 1.6;
      color: var(--text-muted);
      margin-bottom: 35px;
      font-weight: 400;
    }

    .btn-refresh {
      background: linear-gradient(135deg, var(--accent-blue) 0%, #2563eb 100%);
      color: #ffffff;
      border: none;
      padding: 12px 30px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 15px;
      transition: all 0.25s;
      box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-refresh:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(37, 99, 235, 0.45);
      color: #ffffff;
    }

    .btn-refresh:active {
      transform: translateY(0);
    }

    .logo-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 50px;
      padding: 8px 20px;
      margin-bottom: 25px;
      font-size: 13px;
      font-weight: 500;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      color: #93c5fd;
    }
  </style>
</head>
<body>

  <div class="glow-orb orb-1"></div>
  <div class="glow-orb orb-2"></div>

  <div class="maintenance-container">
    
    <div class="logo-badge">
      <img src="assets/Logo.png" alt="Logo" width="22" height="22" style="object-fit:contain;">
      <span>Portal Alumni LP3I</span>
    </div>

    <div class="illustration-box">
      <i class="bi bi-gear-fill cog-main"></i>
      <i class="bi bi-gear-fill cog-sub"></i>
      <i class="bi bi-gear-fill cog-tiny"></i>
    </div>

    <h1>Portal Sedang Pemeliharaan</h1>
    <p>Maaf, portal saat ini sedang dalam perbaikan rutin untuk meningkatkan kualitas layanan.<br>Kami sedang meningkatkan performa dan fitur baru agar sistem berjalan lebih lancar. Kami akan segera kembali online.</p>

    <button onclick="window.location.reload()" class="btn-refresh">
      <i class="bi bi-arrow-clockwise"></i> Segarkan Halaman
    </button>
  </div>

</body>
</html>
