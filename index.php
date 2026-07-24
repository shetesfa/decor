<?php
require_once 'includes/db.php';

// Get all events for display - ORDER BY display_order ASC
$query = "SELECT * FROM events WHERE status = 'active' ORDER BY display_order ASC, id ASC";
$result = mysqli_query($conn, $query);
$events = mysqli_fetch_all($result, MYSQLI_ASSOC);

// If no events with active status, get all
if(empty($events)) {
    $query = "SELECT * FROM events ORDER BY display_order ASC, id ASC";
    $result = mysqli_query($conn, $query);
    $events = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Dan Decor | ዳን ዲኮር - Celebrate Every Moment</title>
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
            scroll-behavior: smooth;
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
            transition: transform 0.3s ease;
        }

        .brand-header:hover .logo-container img {
            transform: scale(1.05);
        }

        .brand-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #5c2a01, #803e00, #6d3b01);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .brand-header p {
            font-size: 1rem;
            color: #c64d01;
            font-weight: 500;
            margin-top: 8px;
        }

        .hero-vibrant {
            background: linear-gradient(105deg, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.2) 100%), 
            url('https://images.pexels.com/photos/1024967/pexels-photo-1024967.jpeg?auto=compress&cs=tinysrgb&w=1600') center/cover no-repeat;
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }

        .hero-content {
            max-width: 800px;
            padding: 0 20px;
            color: white;
            text-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }

        .hero-content h2 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1.4rem;
            margin-bottom: 30px;
            font-weight: 500;
        }

        .btn-glow {
            background: #ff914d;
            border: none;
            padding: 16px 42px;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 60px;
            color: #1e1a17;
            cursor: pointer;
            transition: 0.25s;
            box-shadow: 0 12px 25px rgba(0,0,0,0.2);
            font-family: inherit;
        }

        .btn-glow:hover {
            background: #ffae6e;
            transform: scale(1.03);
            box-shadow: 0 18px 30px rgba(0,0,0,0.25);
        }

        .section-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 60px 30px;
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

        .subhead {
            text-align: center;
            font-size: 1.2rem;
            color: #7a5a44;
            margin-bottom: 50px;
            font-weight: 500;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
            gap: 2rem;
            margin-top: 20px;
        }

        .event-card {
            background: white;
            border-radius: 40px;
            overflow: hidden;
            transition: all 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.1);
            border: 1px solid #ffe6d5;
            cursor: pointer;
            text-decoration: none;
            display: block;
            color: inherit;
        }

        .event-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 45px -12px rgba(0,0,0,0.2);
        }

        .card-img {
            height: 230px;
            background-size: cover;
            background-position: center;
            transition: transform 0.4s ease;
        }

        .event-card:hover .card-img {
            transform: scale(1.05);
        }

        .card-content {
            padding: 28px 24px 32px;
        }

        .card-content h3 {
            font-size: 1.9rem;
            font-weight: 800;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-content p {
            color: #5d4230;
            line-height: 1.5;
        }

        footer {
            background: #221c17;
            color: #f0dbbc;
            text-align: center;
            padding: 45px 25px;
            border-radius: 40px 40px 0 0;
            margin-top: 20px;
        }

        footer p {
            font-size: 1rem;
            margin: 8px 0;
        }

        .highlight {
            color: #ffbc6e;
            font-weight: bold;
        }

        @media (max-width: 760px) {
            .hero-content h2 {
                font-size: 2.2rem;
            }
            .section-title {
                font-size: 2rem;
            }
            .brand-header h1 {
                font-size: 1.8rem;
            }
            .logo-container img {
                height: 45px;
            }
        }
    </style>
</head>
<body>

<div class="brand-header" id="brandHeader">
    <div class="logo-container">
        <img src="images/logo.png" alt="Dan Decor Logo" onerror="this.src='https://via.placeholder.com/60x60?text=DD'">
        <h1>🌟 DAN DECOR 🌟</h1>
    </div>
    <p>ዳን ዲኮር | Elevate Every Celebration — ሽምግልና · ዌዲንግ · Birthday · ክርስትና · Graduation · Sorry Surprises</p>
</div>

<section class="hero-vibrant">
    <div class="hero-content">
        <h2>Make Every Chapter <br>Unforgettable ✨</h2>
        <p>From ሽምግልና (Engagement) to Graduation & Beyond — We Design Emotions</p>
        <button class="btn-glow" onclick="scrollToEvents()">🎨 Explore Celebrations →</button>
    </div>
</section>

<div class="section-container" id="events-section">
    <h2 class="section-title">Our <span>Signature Celebrations</span></h2>
    <div class="subhead">✨ Tailored decor for life's most precious moments ✨</div>
    
    <div class="services-grid">
        <?php foreach($events as $event): 
            $icons = [
                'engagement' => '💍',
                'wedding' => '💒',
                'birthday' => '🎂',
                'sorry' => '💔',
                'baptism' => '🕊️',
                'graduation' => '🎓'
            ];
            $icon = $icons[$event['event_type']] ?? '✨';
            $card_image = !empty($event['card_image']) ? $event['card_image'] : 'https://images.pexels.com/photos/587741/pexels-photo-587741.jpeg';
        ?>
        <a href="event-detail.php?type=<?php echo $event['event_type']; ?>" class="event-card">
            <div class="card-img" style="background-image: url('<?php echo $card_image; ?>');"></div>
            <div class="card-content">
                <h3><?php echo $icon; ?> <?php echo $event['name_am']; ?> · <?php echo $event['name_en']; ?></h3>
                <p><?php echo $event['description']; ?></p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<footer>
    <p>🌟 <span class="highlight">DAN DECOR</span> — ዳን ዲኮር 🌟</p>
    <p>Celebrating ሽምግልና · Weddings · Birthdays · ክርስትና · Graduation · Apology Moments</p>
    <p>📍 Transforming spaces, touching hearts — since 2020</p>
    <p style="margin-top: 18px;">© 2026 Dan Decor | All emotions beautifully designed</p>
</footer>

<script>
    function scrollToEvents() {
        document.getElementById('events-section').scrollIntoView({ behavior: 'smooth' });
    }

    // Admin panel access: Alt+Shift click on logo
    const brandHeader = document.getElementById('brandHeader');
    if(brandHeader) {
        brandHeader.addEventListener('click', function(e) {
            if(e.altKey && e.shiftKey) {
                e.preventDefault();
                window.location.href = 'admin/login.php';
            } else {
                if(window.location.pathname.indexOf('index.php') === -1 && 
                   window.location.pathname !== '/' && 
                   window.location.pathname !== '/dan-decor/') {
                    window.location.href = 'index.php';
                }
            }
        });
    }
</script>

<?php include 'includes/ai-chat-widget.php'; ?>
</body>
</html>