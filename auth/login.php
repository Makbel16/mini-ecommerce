<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';

if (!empty($_SESSION['user_id'])) {
    if (is_admin()) {
        redirect('admin/dashboard.php');
    }
    redirect('user/products.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter email and password.';
    } else {
        $stmt = db()->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            if ($user['role'] === 'admin') {
                redirect('admin/dashboard.php');
            }
            redirect('user/products.php');
        }
        $error = 'Invalid email or password.';
    }
}

$pageTitle = 'Login — MiniShop';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="auth-card auth-card--split">
    <section class="auth-card__left" aria-label="Login form">
        <header class="auth-form__header">
            <div class="auth-form__kicker">Welcome</div>
            <h1>Sign in</h1>
            <p class="subtitle">Access your cart, orders, and a faster checkout.</p>
        </header>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= h($error) ?></div>
        <?php endif; ?>
        <form method="post" class="stack auth-form">
            <div class="field">
                <label class="field__label" for="email">Email</label>
                <div class="field__control">
                    <span class="field__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6.5h16v11H4v-11Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="m4.5 7 7.1 6a1 1 0 0 0 1.3 0l7.1-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input class="field__input" type="email" id="email" name="email" required placeholder="you@example.com" value="<?= h($_POST['email'] ?? '') ?>">
                </div>
            </div>
            <div class="field">
                <label class="field__label" for="password">Password</label>
                <div class="field__control">
                    <span class="field__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 11V8.5a5 5 0 0 1 10 0V11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M6 11h12v9H6v-9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M12 15v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input class="field__input" type="password" id="password" name="password" required placeholder="Your password">
                </div>
            </div>
            <div class="auth-form__row">
                <label class="check">
                    <input type="checkbox" name="remember" value="1">
                    <span>Remember me</span>
                </label>
                <a class="link-muted" href="#" onclick="return false;">Forgot password?</a>
            </div>
            <button type="submit" class="btn auth-form__cta">Sign in</button>
            <p class="muted auth-form__footer">New here? <a href="<?= h(BASE_URL) ?>/auth/register.php">Create an account</a></p>
        </form>

        <div class="auth-below" aria-label="Why sign in">
            <div class="auth-below__title">Why sign in?</div>
            <div class="auth-below__grid" role="list">
                <div class="auth-below__item" role="listitem">
                    <div class="auth-below__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 7 10.5 16.5 4 10" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <div class="auth-below__label">Saved cart</div>
                        <div class="auth-below__desc">Come back anytime—your items stay.</div>
                    </div>
                </div>
                <div class="auth-below__item" role="listitem">
                    <div class="auth-below__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 7h16v12H4V7Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M7 7V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M8 12h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <div class="auth-below__label">Order tracking</div>
                        <div class="auth-below__desc">View history and status updates.</div>
                    </div>
                </div>
                <div class="auth-below__item" role="listitem">
                    <div class="auth-below__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 22s8-4.5 8-12V6l-8-3-8 3v4c0 7.5 8 12 8 12Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="m9 12 2 2 4-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <div class="auth-below__label">Secure access</div>
                        <div class="auth-below__desc">Passwords are safely hashed.</div>
                    </div>
                </div>
                <div class="auth-below__item" role="listitem">
                    <div class="auth-below__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 19V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M4 15h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M8 11h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div>
                        <div class="auth-below__label">Admin-ready</div>
                        <div class="auth-below__desc">Admins get dashboard access.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <aside class="auth-card__right" aria-label="MiniShop product explainer">
        <div class="auth-visual">
            <div class="auth-visual__hero">
                <img class="auth-visual__image" src="<?= h(BASE_URL) ?>/assets/images/auth-hero.jpg" alt="Shopping made simple with MiniShop">
                <div class="auth-visual__overlay">
                    <div class="auth-visual__badge">Why MiniShop</div>
                    <h2 class="auth-visual__title">A faster way to shop essentials</h2>
                    <p class="auth-visual__subtitle">Sign in to save your cart, track orders, and get a smoother checkout.</p>
                </div>
            </div>

            <div class="auth-visual__flow" role="list" aria-label="Shopping flow">
                <div class="flow-step" role="listitem">
                    <span class="flow-dot" aria-hidden="true"></span>
                    <div class="flow-meta">
                        <div class="flow-title">Discover products</div>
                        <div class="flow-desc">Curated items with clean details</div>
                    </div>
                </div>
                <div class="flow-step" role="listitem">
                    <span class="flow-dot" aria-hidden="true"></span>
                    <div class="flow-meta">
                        <div class="flow-title">Save your cart</div>
                        <div class="flow-desc">Pick up where you left off</div>
                    </div>
                </div>
                <div class="flow-step" role="listitem">
                    <span class="flow-dot" aria-hidden="true"></span>
                    <div class="flow-meta">
                        <div class="flow-title">Checkout with confidence</div>
                        <div class="flow-desc">Clear totals and order status</div>
                    </div>
                </div>
            </div>

            <div class="auth-visual__cards" aria-hidden="true">
                <div class="mini-card mini-card--a">
                    <div class="mini-card__spark"></div>
                    <div class="mini-card__row"></div>
                    <div class="mini-card__row mini-card__row--short"></div>
                    <div class="mini-card__pill">In stock</div>
                </div>
                <div class="mini-card mini-card--b">
                    <div class="mini-card__spark"></div>
                    <div class="mini-card__row"></div>
                    <div class="mini-card__row mini-card__row--short"></div>
                    <div class="mini-card__pill mini-card__pill--accent">Fast checkout</div>
                </div>
            </div>
        </div>
    </aside>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
