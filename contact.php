<?php 
include 'header.php'; 

$success = "";
if(isset($_POST['send_message'])){
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $phone   = $conn->real_escape_string($_POST['phone']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contacts (name, email, phone, subject, message) 
            VALUES ('$name', '$email', '$phone', '$subject', '$message')";

    if($conn->query($sql)){
        $success = "✅ Thank you! Your message has been received. We will contact you soon.";
    } else {
        $success = "Error: Please try again.";
    }
}
?>

<div class="hero" style="padding:80px 20px;">
    <h1>Contact LAZ Fashion</h1>
    <p>We'd love to hear from you</p>
</div>

<div class="contact-form">
    <?php if($success) echo "<p class='success'>$success</p>"; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Your Full Name" required>
        <input type="email" name="email" placeholder="Your Email Address" required>
        <input type="text" name="phone" placeholder="Your Phone Number" required>
        <input type="text" name="subject" placeholder="Subject (e.g. Inquiry, Order Issue)" required>
        <textarea name="message" rows="6" placeholder="Write your message here..." required></textarea>
        <button type="submit" name="send_message">Send Message</button>
    </form>
</div>

<?php include 'footer.php'; ?>