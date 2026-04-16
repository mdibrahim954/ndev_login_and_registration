<?php
/**
 * Template Name: Registration page
 * Description: A custom full-width page template loaded via plugin.
 */

get_header(); 

/**
 * @abstract Registration badge options to show a badge on the registration page.
 * 
 * ndev_need_registration_badge
 * ndev_registration_badge
 * 
 * @abstract registration title options to show a custom title on the registration page.
 * 
 * ndev_need_registration_title
 * ndev_after_registration_title
 * ndev_pops_registration_title
 * ndev_before_registration_title
 * 
 * @abstract registration subtitle options to show a custom subtitle on the registration page.
 * 
 * ndev_need_registration_subtitle
 * ndev_registration_subtitle
 * 
 * @abstract registration form options to show/hide form fields on the registration page.
 * 
 */

?>

<div class="ndev-card">
    <div class="ndev-header">
    <?php 
    // Get the badge text from the options table, with a default value of "Create Account"
    if(get_option( "ndev_need_registration_badge", true )) {
        $badge_text = get_option( "ndev_registration_badge", "Create Account" );
        echo '<div class="ndev-badge">'. _e( $badge_text, "ndev" )  .'</div>';
    }


    // Get the title text from the options table, with a default value of "Join ndev today"
    if(get_option( "ndev_need_registration_title", true )) {
        $title = get_option( "ndev_pops_registration_title", "Join <span>ndev</span> today" );

        echo '<h1 class="ndev-title">'.  _e( $title_text_props, "ndev" )  .'</h1>';
    }

    if(get_option( "ndev_need_registration_subtitle", true )) {
        $subtitle = get_option( "ndev_registration_subtitle", "Fill in your details below to get started." );

        echo '<p class="ndev-subtitle">'.  _e( $subtitle, "ndev" )  .'</p>';
    }
    ?>
    
    </div>

    <div class="ndev-divider"></div>

    <div class="ndev-grid">
    <!-- First Name -->
    <div class="ndev-field ndev-col-half">
        <label class="ndev-label" for="ndev-first">
        <span class="material-symbols-outlined ndev-label-icon">
            account_circle
        </span>
        First Name
        </label>
        <div class="ndev-input-wrap">
        <span class="material-symbols-outlined after-input-icon">
            account_circle
        </span>
        <input
            class="ndev-input"
            id="ndev-first"
            type="text"
            placeholder="Enter your first name"
        />
        </div>
        <span class="ndev-hint ndev-error" id="ndev-first-hint"
        >First name is empty.</span
        >
    </div>

    <!-- Last Name -->
    <div class="ndev-field ndev-col-half">
        <label class="ndev-label" for="ndev-last">
        <span class="material-symbols-outlined ndev-label-icon">
            account_circle
        </span>
        Last Name
        </label>
        <div class="ndev-input-wrap">
        <span class="material-symbols-outlined after-input-icon">
            account_circle
        </span>
        <input
            class="ndev-input"
            id="ndev-last"
            type="text"
            placeholder="Enter your last name"
        />
        </div>
        <span class="ndev-hint ndev-error" id="ndev-last-hint"
        >Last name is empty.</span
        >
    </div>

    <!-- Birthday -->
    <div class="ndev-field ndev-col-half">
        <label class="ndev-label" for="ndev-bday">
        <span class="material-symbols-outlined ndev-label-icon">
            cake
        </span>
        Birthday
        </label>
        <div class="ndev-input-wrap">
        <span class="material-symbols-outlined after-input-icon">
            cake
        </span>
        <input
            class="ndev-input"
            id="ndev-bday"
            type="date"
            value="1990-03-03"
        />
        </div>
        <span class="ndev-hint ndev-ok" id="ndev-bday-hint"
        >Selected date: 1990-03-03</span
        >
    </div>

    <!-- Phone -->
    <div class="ndev-field ndev-col-half">
        <label class="ndev-label" for="ndev-phone">
        <span class="material-symbols-outlined ndev-label-icon">
            call
        </span>
        Phone Number
        </label>
        <div class="ndev-input-wrap">
        <span class="material-symbols-outlined after-input-icon">
            call
        </span>
        <input
            class="ndev-input"
            id="ndev-phone"
            type="tel"
            placeholder="Enter your number"
        />
        </div>
        <span class="ndev-hint ndev-error" id="ndev-phone-hint"
        >Phone number is empty.</span
        >
    </div>

    <!-- Email -->
    <div class="ndev-field ndev-col-full">
        <label class="ndev-label" for="ndev-email">
        <span class="material-symbols-outlined ndev-label-icon">
            alternate_email
        </span>
        Email
        </label>
        <div class="ndev-input-wrap">
        <span class="material-symbols-outlined after-input-icon">
            alternate_email
        </span>
        <input
            class="ndev-input"
            id="ndev-email"
            type="email"
            placeholder="Enter your email"
        />
        </div>
        <span class="ndev-hint ndev-error" id="ndev-email-hint"
        >Email is empty.</span
        >
    </div>

    <!-- Password -->
    <div class="ndev-field ndev-col-half">
        <label class="ndev-label" for="ndev-pass">
        <span class="material-symbols-outlined ndev-label-icon">
            lock
        </span>
        Password
        <span class="ndev-info" title="Min 8 chars, 1 uppercase, 1 number"
            >i</span
        >
        </label>
        <div class="ndev-input-wrap">
        <span class="material-symbols-outlined after-input-icon">
            lock
        </span>
        <input
            class="ndev-input ndev-has-eye"
            id="ndev-pass"
            type="password"
            placeholder="Enter your password"
        />
        <span
            class="ndev-eye"
            
            aria-label="Show password"
        >
            <span class="material-symbols-outlined"> visibility </span>
        </span>
        </div>
        <span class="ndev-hint ndev-error" id="ndev-pass-hint"
        >Password is invalid.</span
        >
    </div>

    <!-- Confirm Password -->
    <div class="ndev-field ndev-col-half">
        <label class="ndev-label" for="ndev-confirm">
        <span class="material-symbols-outlined ndev-label-icon">
            lock
        </span>
        Confirm Password
        </label>
        <div class="ndev-input-wrap">
        <span class="material-symbols-outlined after-input-icon">
            lock
        </span>
        <input
            class="ndev-input ndev-has-eye"
            id="ndev-confirm"
            type="password"
            placeholder="Confirm your password"
        />
        <span
            class="ndev-eye"

            aria-label="Show password"
        >
            <span class="material-symbols-outlined"> visibility </span>
        </span>
        </div>
        <span class="ndev-hint ndev-error" id="ndev-confirm-hint"
        >Password field is empty.</span
        >
    </div>

    <!-- Gender -->
    <div class="ndev-field ndev-col-full">
        <label class="ndev-label">
        <span class="ndev-label-icon">
            <svg
            width="100%"
            viewBox="0 0 680 420"
            role="img"
            xmlns="http://www.w3.org/2000/svg"
            >
            <title>Gender symbols</title>
            <desc>Female and male gender symbols side by side</desc>

            <!-- Female symbol (♀) -->
            <circle
                cx="255"
                cy="170"
                r="80"
                fill="none"
                stroke="#4da6ff"
                stroke-width="22"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <line
                x1="255"
                y1="250"
                x2="255"
                y2="340"
                stroke="#4da6ff"
                stroke-width="22"
                stroke-linecap="round"
            />
            <line
                x1="215"
                y1="300"
                x2="295"
                y2="300"
                stroke="#4da6ff"
                stroke-width="22"
                stroke-linecap="round"
            />

            <!-- Male symbol (♂) -->
            <circle
                cx="415"
                cy="270"
                r="80"
                fill="none"
                stroke="#4da6ff"
                stroke-width="22"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <line
                x1="474"
                y1="211"
                x2="545"
                y2="140"
                stroke="#4da6ff"
                stroke-width="22"
                stroke-linecap="round"
            />
            <line
                x1="545"
                y1="140"
                x2="505"
                y2="140"
                stroke="#4da6ff"
                stroke-width="22"
                stroke-linecap="round"
            />
            <line
                x1="545"
                y1="140"
                x2="545"
                y2="180"
                stroke="#4da6ff"
                stroke-width="22"
                stroke-linecap="round"
            />
            </svg>
        </span>
        Gender
        </label>
        <div class="ndev-gender-group">
        <label class="ndev-radio-label">
            <input type="radio" name="ndev-gender" value="male" checked />
            Male
        </label>
        <label class="ndev-radio-label">
            <input type="radio" name="ndev-gender" value="female" /> Female
        </label>
        <label class="ndev-radio-label">
            <input type="radio" name="ndev-gender" value="other" /> Prefer not
            to say
        </label>
        </div>
    </div>
    </div>
    <!-- /grid -->

    <div class="ndev-btn-wrap" style="margin-top: 28px">
    <button class="ndev-button" type="button">Register</button>
    </div>

    <p class="ndev-login-link">
    Already have an account? <a href="#">Sign in</a>
    </p>
</div>

<?php get_footer(); ?>