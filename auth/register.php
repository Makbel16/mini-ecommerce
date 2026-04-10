<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';

if (!empty($_SESSION['user_id'])) {
    redirect('user/products.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = db()->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'That email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = db()->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $ins->execute([$name, $email, $hash, 'user']);
            $uid = (int) db()->lastInsertId();
            $_SESSION['user_id'] = $uid;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'user';
            set_flash('success', 'Welcome! Your account was created.');
            redirect('user/products.php');
        }
    }
}

$pageTitle = 'Register — MiniShop';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="auth-card auth-card--split">
    <section class="auth-card__left" aria-label="Registration form">
        <header class="auth-form__header">
            <div class="auth-form__kicker">Get started</div>
            <h1>Create account</h1>
            <p class="subtitle">Save your cart, track orders, and checkout faster.</p>
        </header>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= h($error) ?></div>
        <?php endif; ?>
        <form method="post" class="stack auth-form">
            <div class="field">
                <label class="field__label" for="name">Full name</label>
                <div class="field__control">
                    <span class="field__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" stroke="currentColor" stroke-width="2"/>
                            <path d="M4 20a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input class="field__input" type="text" id="name" name="name" required placeholder="Your name" value="<?= h($_POST['name'] ?? '') ?>">
                </div>
            </div>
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
                    <input class="field__input" type="password" id="password" name="password" required minlength="6" placeholder="At least 6 characters">
                </div>
            </div>
            <div class="field">
                <label class="field__label" for="confirm">Confirm password</label>
                <div class="field__control">
                    <span class="field__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 11V8.5a5 5 0 0 1 10 0V11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M6 11h12v9H6v-9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M10 16.2 11.6 18 14.7 14.6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <input class="field__input" type="password" id="confirm" name="confirm" required minlength="6" placeholder="Repeat password">
                </div>
            </div>
            <button type="submit" class="btn auth-form__cta">Create account</button>
            <p class="muted auth-form__footer">Already have an account? <a href="<?= h(BASE_URL) ?>/auth/login.php">Sign in</a></p>
        </form>
    </section>
    <aside class="auth-card__right" aria-label="MiniShop product explainer">
        <div class="auth-visual">
            <div class="auth-visual__hero">
                <img class="auth-visual__image" src="<?= h(BASE_URL) ?>/assets/images/auth-hero.jpg" alt="MiniShop account benefits illustration">
                <div class="auth-visual__overlay">
                    <div class="auth-visual__badge">Get started</div>
                    <h2 class="auth-visual__title">Create an account in seconds</h2>
                    <p class="auth-visual__subtitle">Register to keep your cart, view order history, and check delivery status anytime.</p>
                </div>
            </div>

            <div class="auth-visual__stats" role="list" aria-label="Benefits">
                <div class="stat" role="listitem">
                    <div class="stat__num">1</div>
                    <div class="stat__text">
                        <div class="stat__title">Saved cart</div>
                        <div class="stat__desc">Your items stay with you</div>
                    </div>
                </div>
                <div class="stat" role="listitem">
                    <div class="stat__num">2</div>
                    <div class="stat__text">
                        <div class="stat__title">Order tracking</div>
                        <div class="stat__desc">See status updates clearly</div>
                    </div>
                </div>
                <div class="stat" role="listitem">
                    <div class="stat__num">3</div>
                    <div class="stat__text">
                        <div class="stat__title">Faster checkout</div>
                        <div class="stat__desc">Less typing next time</div>
                    </div>
                </div>
            </div>

            <div class="auth-visual__progress" aria-hidden="true">
                <div class="progress-bar"><span class="progress-bar__fill"></span></div>
                <div class="progress-caption">Setting up your account…</div>
            </div>

            <div class="auth-visual__cards" aria-hidden="true">
                <div class="mini-card mini-card--a">
                    <div class="mini-card__spark"></div>
                    <div class="mini-card__row"></div>
                    <div class="mini-card__row mini-card__row--short"></div>
                    <div class="mini-card__pill">Secure</div>
                </div>
                <div class="mini-card mini-card--b">
                    <div class="mini-card__spark"></div>
                    <div class="mini-card__row"></div>
                    <div class="mini-card__row mini-card__row--short"></div>
                    <div class="mini-card__pill mini-card__pill--accent">Personalized</div>
                </div>
            </div>
        </div>
    </aside>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
