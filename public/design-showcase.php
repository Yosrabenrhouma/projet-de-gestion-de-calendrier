<?php
session_start();
require '../src/calendar/bootstrap.php';
$title = 'Design Showcase 2026';
require '../views/header.php';
?>

<div class="container-fluid px-4 py-5">
    <!-- Hero Section -->
    <div class="text-center mb-5">
        <h1 class="mb-4" style="animation: gradient-flow 6s ease infinite;">✨ Mon Calendrier 2026 ✨</h1>
        <p style="font-size: 1.2rem; color: #718096; font-weight: 500;">Design moderne avec Glassmorphism & Micro-interactions</p>
    </div>

    <!-- Buttons Showcase -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 style="color: #667eea; font-weight: 700; margin-bottom: 1.5rem;">🎯 Boutons Modernes 2026</h2>
            <div class="glass" style="padding: 2rem; border-radius: 20px;">
                <div class="d-flex flex-wrap gap-3">
                    <button class="btn-modern btn-modern-primary">Primaire</button>
                    <button class="btn-modern btn-modern-secondary">Secondaire</button>
                    <button class="btn-modern btn-modern-success">Succès</button>
                    <button class="btn-modern btn-modern-danger">Danger</button>
                    <button class="btn-modern btn-modern-warning">Attention</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Glass Morphism Cards -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 style="color: #667eea; font-weight: 700; margin-bottom: 1.5rem;">🎨 Glassmorphism Cards</h2>
        </div>
        <div class="col-md-4 mb-4">
            <div class="glass" style="padding: 2rem; border-radius: 20px; height: 100%; backdrop-filter: blur(20px);">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">💻</div>
                <h3 style="color: #1a202c; font-weight: 700; margin-bottom: 0.75rem;">Moderne</h3>
                <p style="color: #718096; line-height: 1.6;">Design contemporary avec glassmorphism et blur effects.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="glass" style="padding: 2rem; border-radius: 20px; height: 100%; backdrop-filter: blur(20px);">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">✨</div>
                <h3 style="color: #1a202c; font-weight: 700; margin-bottom: 0.75rem;">Cute</h3>
                <p style="color: #718096; line-height: 1.6;">Animations playful et micro-interactions adorables.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="glass" style="padding: 2rem; border-radius: 20px; height: 100%; backdrop-filter: blur(20px);">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🚀</div>
                <h3 style="color: #1a202c; font-weight: 700; margin-bottom: 0.75rem;">Interactif</h3>
                <p style="color: #718096; line-height: 1.6;">Transitions fluides et expérience utilisateur premium.</p>
            </div>
        </div>
    </div>

    <!-- Input Showcase -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 style="color: #667eea; font-weight: 700; margin-bottom: 1.5rem;">📝 Champs de Saisie Modernes</h2>
            <div class="glass" style="padding: 2rem; border-radius: 20px;">
                <form>
                    <div class="mb-3">
                        <label style="font-weight: 700; color: #1a202c;">Nom d'utilisateur</label>
                        <input type="text" class="form-control" style="border: 2px solid rgba(102, 126, 234, 0.2); border-radius: 14px; padding: 0.85rem; backdrop-filter: blur(5px);" placeholder="Entrez votre nom...">
                    </div>
                    <div class="mb-3">
                        <label style="font-weight: 700; color: #1a202c;">Email</label>
                        <input type="email" class="form-control" style="border: 2px solid rgba(102, 126, 234, 0.2); border-radius: 14px; padding: 0.85rem; backdrop-filter: blur(5px);" placeholder="votre@email.com">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Cute Elements -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 style="color: #667eea; font-weight: 700; margin-bottom: 1.5rem;">🎀 Éléments Cute</h2>
            <div class="glass" style="padding: 2rem; border-radius: 20px;">
                <div class="mb-3">
                    <span class="badge-cute badge-cute-pink">💕 Rose Cute</span>
                    <span class="badge-cute badge-cute-blue">💙 Bleu Cute</span>
                    <span class="badge-cute badge-cute-yellow">💛 Jaune Cute</span>
                    <span class="badge-cute badge-cute-purple">💜 Violet Cute</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Colors & Typography -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 style="color: #667eea; font-weight: 700; margin-bottom: 1.5rem;">🎨 Palette de Couleurs 2026</h2>
            <div class="glass" style="padding: 2rem; border-radius: 20px;">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 60px; border-radius: 12px; margin-bottom: 0.5rem;"></div>
                        <p style="color: #1a202c; font-weight: 600;">Gradient Principal</p>
                        <small style="color: #718096;">#667eea → #764ba2</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); height: 60px; border-radius: 12px; margin-bottom: 0.5rem;"></div>
                        <p style="color: #1a202c; font-weight: 600;">Succès</p>
                        <small style="color: #718096;">#10b981</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); height: 60px; border-radius: 12px; margin-bottom: 0.5rem;"></div>
                        <p style="color: #1a202c; font-weight: 600;">Danger</p>
                        <small style="color: #718096;">#ef4444</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); height: 60px; border-radius: 12px; margin-bottom: 0.5rem;"></div>
                        <p style="color: #1a202c; font-weight: 600;">Attention</p>
                        <small style="color: #718096;">#f59e0b</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="row">
        <div class="col-12">
            <h2 style="color: #667eea; font-weight: 700; margin-bottom: 1.5rem;">✨ Caractéristiques 2026</h2>
            <div class="list-cute">
                <li>🎨 <strong>Glassmorphism</strong> - Design moderne avec effet verre</li>
                <li>✨ <strong>Micro-animations</strong> - Transitions fluides et playful</li>
                <li>💎 <strong>Backdrop Filter</strong> - Blur effects professionnels</li>
                <li>🎯 <strong>Cubic-bezier</strong> - Animations premium avec courbes courbes</li>
                <li>📱 <strong>Responsive</strong> - Optimisé pour tous les appareils</li>
                <li>🎀 <strong>Cute Design</strong> - Éléments adorables et modernes</li>
                <li>⚡ <strong>Performance</strong> - CSS optimisé et léger</li>
                <li>🎨 <strong>Accessibilité</strong> - Contraste et lisibilité améliorés</li>
            </div>
        </div>
    </div>
</div>

<style>
    .list-cute {
        list-style: none;
        padding: 0;
    }

    .list-cute li {
        padding: 1rem;
        margin-bottom: 0.75rem;
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border-left: 4px solid #667eea;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .list-cute li:hover {
        transform: translateX(8px);
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.15);
        background: rgba(255, 255, 255, 0.9);
    }
</style>

<?php require '../views/footer.php'; ?>
