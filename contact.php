<?php
$pageTitle = 'Contact';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    
    // Save contact message to database
    if (!empty(trim($name)) && !empty(trim($email)) && !empty(trim($message))) {
        save_contact_message($name, $email, $message);
        set_flash('success', 'Message sent successfully! We will contact you soon.');
        redirect('contact.php');
    } else {
        set_flash('danger', 'Please fill in all fields.');
    }
}

include __DIR__ . '/includes/header.php';
?>

<h1 class="section-title">Contact Us</h1>
<p class="section-subtitle">Get in touch with our team</p>

<!-- Contact Info Section -->
<section class="section" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-bottom: 50px;">
    <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
        <h3 style="margin-bottom: 15px; color: #2c3e50; font-size: 18px;">Email</h3>
        <p style="margin: 0;"><a href="mailto:hanimorltd@gmail.com" style="color: #8b7355; text-decoration: none; font-weight: 500;">hanimorltd@gmail.com</a></p>
    </div>

    <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
        <h3 style="margin-bottom: 15px; color: #2c3e50; font-size: 18px;">WhatsApp</h3>
        <p style="margin: 0;"><a href="https://wa.me/8801893399532" style="color: #8b7355; text-decoration: none; font-weight: 500;">01893399532</a></p>
    </div>

    <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
        <h3 style="margin-bottom: 15px; color: #2c3e50; font-size: 18px;">Facebook</h3>
        <p style="margin: 0;"><a href="https://www.facebook.com/profile.php?id=61585109940372" target="_blank" style="color: #8b7355; text-decoration: none; font-weight: 500;">Visit our Facebook</a></p>
    </div>
</section>

<!-- Message Form Section -->
<section class="section" style="max-width: 600px; margin: 0 auto;">
    <h2 class="section-title" style="font-size: 24px; margin-bottom: 40px; color: #2c3e50; text-transform: uppercase; letter-spacing: 1px; text-align: center;">Send us a Message</h2>
    
    <form method="post" style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #2c3e50;">Name <span style="color: #e74c3c;">*</span></label>
            <input type="text" name="name" placeholder="Enter your name" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #2c3e50;">Email <span style="color: #e74c3c;">*</span></label>
            <input type="email" name="email" placeholder="Enter your email" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box;" required>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #2c3e50;">Message <span style="color: #e74c3c;">*</span></label>
            <textarea name="message" placeholder="Write your message here..." style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box; min-height: 150px; font-family: Arial;" required></textarea>
        </div>

        <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 16px;">Send Message</button>
    </form>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
