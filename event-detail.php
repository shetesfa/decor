<?php
session_start();
require_once 'includes/db.php';

// Get event type from URL
$event_type = isset($_GET['type']) ? mysqli_real_escape_string($conn, $_GET['type']) : '';

if(empty($event_type)) {
    header('Location: index.php');
    exit;
}

// Get event details
$query = "SELECT * FROM events WHERE event_type = '$event_type'";
$result = mysqli_query($conn, $query);
$event = mysqli_fetch_assoc($result);

if(!$event) {
    header('Location: index.php');
    exit;
}

// Get packages for this event
$packages_query = "SELECT * FROM event_packages WHERE event_type = '$event_type' AND status = 'active' ORDER BY price";
$packages_result = mysqli_query($conn, $packages_query);
$packages = mysqli_fetch_all($packages_result, MYSQLI_ASSOC);

// Get gallery with media (images, GIFs, videos)
$gallery_query = "SELECT * FROM event_gallery WHERE event_type = '$event_type' AND status = 'active' ORDER BY display_order";
$gallery_result = mysqli_query($conn, $gallery_query);
$gallery = mysqli_fetch_all($gallery_result, MYSQLI_ASSOC);

// Icons mapping
$icons = [
    'engagement' => '💍',
    'wedding' => '💒',
    'birthday' => '🎂',
    'sorry' => '💔',
    'baptism' => '🕊️',
    'graduation' => '🎓'
];
$icon = $icons[$event_type] ?? '✨';
$hero_image = !empty($event['hero_image']) ? $event['hero_image'] : 'https://images.pexels.com/photos/1024967/pexels-photo-1024967.jpeg';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dan Decor | <?php echo $event['name_am']; ?> - <?php echo $event['name_en']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #fffaf5 0%, #fff5eb 100%);
            color: #2c241e;
        }

        .brand-header {
            text-align: center;
            padding: 20px 24px;
            background: rgba(255, 245, 235, 0.96);
            border-bottom: 2px solid #341701;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .logo-container img {
            height: 60px;
            width: auto;
        }

        .brand-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #5c2a01, #803e00, #6d3b01);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .back-btn {
            position: fixed;
            top: 100px;
            left: 30px;
            background: #ff914d;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #ffae6e;
            transform: translateX(-5px);
        }

        .hero-section {
            background: linear-gradient(105deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.2) 100%), url('<?php echo $hero_image; ?>') center/cover no-repeat;
            min-height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }

        .hero-section h1 {
            font-size: 4rem;
            color: white;
            text-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }

        .event-detail {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 30px;
        }

        .event-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .event-description {
            font-size: 1.2rem;
            line-height: 1.8;
            color: #5d4230;
            max-width: 800px;
            margin: 0 auto;
        }

        .packages-section {
            margin: 60px 0;
        }

        .section-title {
            font-size: 2.6rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 20px;
            color: #c46f2e;
        }

        .section-title span {
            background: linear-gradient(120deg, #e08634, #ffb347);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .package-card {
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .package-card:hover {
            transform: translateY(-10px);
        }

        .package-img {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .package-content {
            padding: 30px;
            text-align: center;
        }

        .package-card h3 {
            font-size: 1.8rem;
            color: #ff914d;
            margin-bottom: 15px;
        }

        .price {
            font-size: 2.5rem;
            font-weight: 800;
            color: #c46f2e;
            margin: 20px 0;
        }

        .price small {
            font-size: 1rem;
            font-weight: 400;
        }

        .features {
            list-style: none;
            margin: 25px 0;
            text-align: left;
        }

        .features li {
            padding: 8px 0;
            border-bottom: 1px solid #ffe6d5;
        }

        .book-btn {
            background: #ff914d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
        }

        .book-btn:hover {
            background: #ffae6e;
            transform: scale(1.02);
        }

        .gallery-section {
            margin: 60px 0;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .gallery-item {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: 0.3s;
            cursor: pointer;
        }

        .gallery-item:hover {
            transform: scale(1.03);
        }

        .gallery-img, .gallery-gif, .gallery-video {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .gallery-video {
            object-fit: cover;
        }

        .gallery-caption {
            padding: 12px;
            text-align: center;
            background: white;
            color: #5d4230;
        }

        footer {
            background: #221c17;
            color: #f0dbbc;
            text-align: center;
            padding: 40px;
            margin-top: 60px;
        }

        .highlight {
            color: #ffbc6e;
        }

        /* Lightbox for images */
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .lightbox.active {
            display: flex;
        }

        .lightbox-content {
            max-width: 90%;
            max-height: 90%;
        }

        .close-lightbox {
            position: absolute;
            top: 20px;
            right: 40px;
            color: white;
            font-size: 40px;
            cursor: pointer;
        }

        /* Popup Modal Styles */
        .booking-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .booking-modal.active {
            display: flex;
        }

        .modal-container {
            background: white;
            border-radius: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            background: linear-gradient(135deg, #ff914d, #ff6b35);
            padding: 20px;
            border-radius: 30px 30px 0 0;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 1.5rem;
        }

        .close-modal {
            font-size: 28px;
            cursor: pointer;
            transition: 0.3s;
        }

        .close-modal:hover {
            transform: scale(1.2);
        }

        .modal-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #5d4230;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1.8px solid #f5ddc4;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            transition: 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ff914d;
            box-shadow: 0 0 0 3px rgba(255, 145, 77, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .submit-btn {
            background: #ff914d;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #ffae6e;
            transform: translateY(-2px);
        }

        .submit-btn.loading {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .telegram-note {
            font-size: 0.8rem;
            color: #7a5a44;
            text-align: center;
            margin-top: 15px;
        }

        @media (max-width: 760px) {
            .hero-section h1 {
                font-size: 2rem;
            }
            .back-btn {
                top: 80px;
                left: 15px;
                padding: 8px 16px;
                font-size: 0.9rem;
            }
            .section-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<div class="brand-header" onclick="goToHome()">
    <div class="logo-container">
        <img src="images/logo.png" alt="Dan Decor Logo" onerror="this.src='https://via.placeholder.com/60x60?text=DD'">
        <h1>🌟 DAN DECOR 🌟</h1>
    </div>
</div>

<button class="back-btn" onclick="goBack()">← Back to All Events</button>

<div class="hero-section">
    <h1><?php echo $icon; ?> <?php echo $event['name_am']; ?> · <?php echo $event['name_en']; ?></h1>
</div>

<div class="event-detail">
    <div class="event-header">
        <div class="event-description">
            <?php echo $event['long_description']; ?>
        </div>
    </div>

    <div class="packages-section">
        <h2 class="section-title">✨ Our <span>Packages</span> ✨</h2>
        <div class="packages-grid">
            <?php foreach($packages as $package): 
                $package_img = !empty($package['package_image']) ? $package['package_image'] : 'https://images.pexels.com/photos/587741/pexels-photo-587741.jpeg';
            ?>
            <div class="package-card">
                <div class="package-img" style="background-image: url('<?php echo $package_img; ?>');"></div>
                <div class="package-content">
                    <h3><?php echo $package['package_name']; ?></h3>
                    <div class="price">
                        Br <?php echo number_format($package['price'], 2); ?>
                        <small>ETB</small>
                    </div>
                    <ul class="features">
                        <?php 
                        $features = explode(',', $package['features']);
                        foreach($features as $feature): ?>
                        <li>✓ <?php echo trim($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button class="book-btn" onclick="openBookingModal('<?php echo $event['name_am']; ?>', '<?php echo $package['package_name']; ?>', <?php echo $package['price']; ?>)">
                        Book This Package →
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if(count($gallery) > 0): ?>
    <div class="gallery-section">
        <h2 class="section-title">📸 <span>Real Moments</span> Gallery 📸</h2>
        <div class="gallery-grid">
            <?php foreach($gallery as $media): ?>
            <div class="gallery-item" onclick="openLightbox('<?php echo $media['media_path']; ?>', '<?php echo $media['media_type']; ?>')">
                <?php if($media['media_type'] == 'video'): ?>
                    <video class="gallery-video" muted loop>
                        <source src="<?php echo $media['media_path']; ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                <?php elseif($media['media_type'] == 'gif'): ?>
                    <img class="gallery-gif" src="<?php echo $media['media_path']; ?>" alt="<?php echo $media['caption']; ?>">
                <?php else: ?>
                    <img class="gallery-img" src="<?php echo $media['media_path']; ?>" alt="<?php echo $media['caption']; ?>">
                <?php endif; ?>
                <div class="gallery-caption"><?php echo $media['caption']; ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Booking Popup Modal -->
<div id="bookingModal" class="booking-modal">
    <div class="modal-container">
        <div class="modal-header">
            <h3>✨ Request a Quote ✨</h3>
            <span class="close-modal" onclick="closeBookingModal()">&times;</span>
        </div>
        <div class="modal-body">
            <form id="bookingForm" onsubmit="return submitBooking(event)">
                <input type="hidden" id="event_type" value="<?php echo $event_type; ?>">
                <input type="hidden" id="package_name" value="">
                
                <div class="form-group">
                    <label>📝 Your Full Name *</label>
                    <input type="text" id="name" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label>📞 Phone Number *</label>
                    <input type="tel" id="phone" placeholder="Enter your phone number" required>
                </div>
                
                <div class="form-group">
                    <label>📱 Telegram Username *</label>
                    <input type="text" id="telegram_username" placeholder="@username or just username" required>
                    <small style="color: #7a5a44;">We will contact you on Telegram</small>
                </div>
                
                <div class="form-group">
                    <label>🎉 Event Type</label>
                    <input type="text" id="display_event_type" readonly style="background: #fff5eb; cursor: not-allowed;">
                </div>
                
                <div class="form-group">
                    <label>📦 Selected Package</label>
                    <input type="text" id="display_package" readonly style="background: #fff5eb; cursor: not-allowed;">
                </div>
                
                <div class="form-group">
                    <label>💬 Additional Message (Optional)</label>
                    <textarea id="message" placeholder="Tell us about your vision, colors, or special requests..."></textarea>
                </div>
                
                <button type="submit" class="submit-btn" id="submitBtn">📨 Send Request →</button>
                <p class="telegram-note">💡 We will contact you within 24 hours on Telegram</p>
            </form>
        </div>
    </div>
</div>

<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <span class="close-lightbox">&times;</span>
    <div class="lightbox-content">
        <img id="lightbox-img" style="max-width: 100%; max-height: 90vh; display: none;">
        <video id="lightbox-video" controls style="max-width: 100%; max-height: 90vh; display: none;">
            <source src="" type="video/mp4">
        </video>
    </div>
</div>

<footer>
    <p>🌟 <span class="highlight">DAN DECOR</span> — ዳን ዲኮር 🌟</p>
    <p>Transforming spaces, touching hearts — since 2020</p>
</footer>

<script>
    let currentEventName = '';
    let currentPackageName = '';
    let currentPrice = '';

    function goToHome() {
        window.location.href = 'index.php';
    }

    function goBack() {
        window.location.href = 'index.php';
    }

    function openBookingModal(eventName, packageName, price) {
        currentEventName = eventName;
        currentPackageName = packageName;
        currentPrice = price;
        
        document.getElementById('display_event_type').value = eventName;
        document.getElementById('display_package').value = packageName + ' (Br ' + price.toLocaleString() + ' ETB)';
        document.getElementById('package_name').value = packageName;
        
        // Reset form and button state
        document.getElementById('bookingForm').reset();
        document.getElementById('display_event_type').value = eventName;
        document.getElementById('display_package').value = packageName + ' (Br ' + price.toLocaleString() + ' ETB)';
        document.getElementById('package_name').value = packageName;
        
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '📨 Send Request →';
        submitBtn.disabled = false;
        submitBtn.classList.remove('loading');
        
        document.getElementById('bookingModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeBookingModal() {
        document.getElementById('bookingModal').classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    function submitBooking(event) {
        event.preventDefault();
        
        const name = document.getElementById('name').value;
        const phone = document.getElementById('phone').value;
        const telegramUsername = document.getElementById('telegram_username').value;
        const eventType = document.getElementById('event_type').value;
        const packageName = document.getElementById('package_name').value;
        const message = document.getElementById('message').value;
        
        if(!name || !phone || !telegramUsername) {
            alert('❌ Please fill all required fields (Name, Phone, Telegram Username)');
            return false;
        }
        
        // Clean telegram username (remove @ if present)
        let cleanTelegram = telegramUsername.replace('@', '');
        
        const formData = new FormData();
        formData.append('name', name);
        formData.append('phone', phone);
        formData.append('telegram_username', cleanTelegram);
        formData.append('event_type', eventType);
        formData.append('package_name', packageName);
        formData.append('message', message);
        
        // Show loading state
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '⏳ Sending...';
        submitBtn.disabled = true;
        submitBtn.classList.add('loading');
        
        fetch('submit-inquiry.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('✅ ' + data.message);
                closeBookingModal();
            } else {
                alert('❌ Error: ' + data.message);
                // Reset button on error
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                submitBtn.classList.remove('loading');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ Network error. Please try again.');
            // Reset button on error
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            submitBtn.classList.remove('loading');
        });
        
        return false;
    }

    function openLightbox(mediaPath, mediaType) {
        const lightbox = document.getElementById('lightbox');
        const img = document.getElementById('lightbox-img');
        const video = document.getElementById('lightbox-video');
        
        if(mediaType === 'video') {
            img.style.display = 'none';
            video.style.display = 'block';
            video.querySelector('source').src = mediaPath;
            video.load();
        } else {
            video.style.display = 'none';
            img.style.display = 'block';
            img.src = mediaPath;
        }
        
        lightbox.classList.add('active');
    }

    function closeLightbox() {
        const lightbox = document.getElementById('lightbox');
        const video = document.getElementById('lightbox-video');
        video.pause();
        lightbox.classList.remove('active');
    }

    // Auto-play videos on hover
    document.querySelectorAll('.gallery-video').forEach(video => {
        video.addEventListener('mouseenter', () => video.play());
        video.addEventListener('mouseleave', () => video.pause());
    });

    // Close modal when clicking outside
    document.getElementById('bookingModal').addEventListener('click', function(e) {
        if(e.target === this) {
            closeBookingModal();
        }
    });

    // Admin panel access: Alt+Shift click on logo (NO REDIRECT LOOP)
    document.querySelector('.brand-header').addEventListener('click', function(e) {
        if(e.altKey && e.shiftKey) {
            window.location.href = 'admin/login.php';
        }
    });
</script>

<?php include 'includes/ai-chat-widget.php'; ?>
</body>
</html>