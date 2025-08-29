<?php
// Get parameters from URL
$studentName = $_GET['name'] ?? 'Certificate Holder';
$serialNumber = $_GET['serial'] ?? 'N/A';
$currentDate = date('F j, Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Python Training Certificate - <?php echo htmlspecialchars($studentName); ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            --gold-gradient: linear-gradient(135deg, #ffd700, #ffed4e, #fff5b7);
            --certificate-bg: #fefefe;
            --text-primary: #1a202c;
            --text-secondary: #4a5568;
            --accent-gold: #d4af37;
            --accent-blue: #667eea;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--primary-gradient);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .certificate-wrapper {
            position: relative;
            max-width: 900px;
            width: 100%;
            margin-bottom: 30px;
            animation: slideInScale 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideInScale {
            0% {
                opacity: 0;
                transform: scale(0.8) translateY(50px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .certificate-container {
            background: var(--certificate-bg);
            border-radius: 20px;
            box-shadow: 
                0 25px 100px rgba(0, 0, 0, 0.15),
                0 10px 40px rgba(102, 126, 234, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.6);
            overflow: hidden;
            position: relative;
        }

        .certificate-border {
            background: var(--gold-gradient);
            padding: 12px;
            position: relative;
        }

        .certificate-border::before {
            content: '';
            position: absolute;
            top: 6px;
            left: 6px;
            right: 6px;
            bottom: 6px;
            border: 2px solid rgba(255, 255, 255, 0.8);
            border-radius: 14px;
            pointer-events: none;
        }

        .certificate-content {
            background: var(--certificate-bg);
            padding: 60px;
            border-radius: 8px;
            position: relative;
            text-align: center;
            min-height: 600px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Watermark background */
        .certificate-content::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
            height: 400px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="45" fill="none" stroke="rgba(102,126,234,0.03)" stroke-width="2"/><text x="50" y="55" text-anchor="middle" font-size="10" fill="rgba(102,126,234,0.05)" font-family="serif">CERTIFIED</text></svg>') center/contain no-repeat;
            pointer-events: none;
            z-index: 0;
        }

        .certificate-header {
            position: relative;
            z-index: 1;
        }

        .logo-section {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            margin-bottom: 30px;
        }

        .logo-container {
            position: relative;
            padding: 20px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
            border-radius: 50%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .logo-container:hover {
            transform: translateY(-5px) rotate(5deg);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .logo {
            width: 90px;
            height: 90px;
            object-fit: contain;
        }

        .certificate-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.5em;
            font-weight: 700;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .certificate-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 150px;
            height: 4px;
            background: var(--gold-gradient);
            border-radius: 2px;
        }

        .certificate-subtitle {
            font-size: 1.4em;
            color: var(--text-secondary);
            margin-bottom: 40px;
            font-weight: 400;
            letter-spacing: 1px;
        }

        .certificate-body {
            position: relative;
            z-index: 1;
            margin: 40px 0;
        }

        .awarded-section {
            margin: 30px 0;
        }

        .awarded-text {
            font-size: 1.3em;
            color: var(--text-secondary);
            margin-bottom: 20px;
            font-style: italic;
        }

        .recipient-name {
            font-family: 'Playfair Display', serif;
            font-size: 4em;
            font-weight: 700;
            color: var(--text-primary);
            margin: 30px 0;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
            position: relative;
            line-height: 1.1;
            animation: nameGlow 2s ease-in-out infinite alternate;
        }

        @keyframes nameGlow {
            0% { text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1); }
            100% { text-shadow: 2px 2px 20px rgba(102, 126, 234, 0.2); }
        }

        .completion-text {
            font-size: 1.2em;
            color: var(--text-secondary);
            line-height: 1.8;
            margin: 30px auto;
            max-width: 600px;
            font-weight: 400;
        }

        .course-highlight {
            background: linear-gradient(135deg, var(--accent-blue), #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 600;
            font-size: 1.1em;
        }

        .certificate-footer {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 40px;
            align-items: end;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px solid #e2e8f0;
        }

        .footer-section {
            text-align: center;
        }

        .signature-section {
            position: relative;
        }

        .signature-line {
            width: 180px;
            height: 3px;
            background: var(--gold-gradient);
            margin: 20px auto 10px;
            border-radius: 2px;
            position: relative;
        }

        .signature-line::before {
            content: '✓';
            position: absolute;
            right: -30px;
            top: -15px;
            color: var(--accent-gold);
            font-weight: bold;
            font-size: 20px;
        }

        .signature-text {
            font-size: 1.1em;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 5px;
        }

        .signature-subtitle {
            font-size: 0.9em;
            color: var(--text-secondary);
            font-style: italic;
        }

        .info-badge {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border: 2px solid rgba(102, 126, 234, 0.2);
            border-radius: 12px;
            padding: 15px;
            font-size: 1em;
            color: var(--text-primary);
        }

        .info-badge strong {
            color: var(--accent-blue);
            display: block;
            margin-bottom: 5px;
        }

        .verification-qr {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2em;
            margin: 0 auto 10px;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 30px;
            animation: slideUp 1s ease-out 0.5s both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn {
            padding: 16px 32px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
            box-shadow: 0 8px 30px rgba(255, 107, 107, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.9);
            color: var(--accent-blue);
            border: 2px solid var(--accent-blue);
            backdrop-filter: blur(10px);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        /* Floating elements animation */
        .floating-element {
            position: absolute;
            pointer-events: none;
            opacity: 0.1;
            animation: float 8s ease-in-out infinite;
        }

        .float-1 {
            top: 10%;
            left: 5%;
            font-size: 2em;
            color: var(--accent-gold);
            animation-delay: 0s;
        }

        .float-2 {
            top: 20%;
            right: 8%;
            font-size: 1.5em;
            color: var(--accent-blue);
            animation-delay: 2s;
        }

        .float-3 {
            bottom: 30%;
            left: 10%;
            font-size: 1.8em;
            color: var(--accent-gold);
            animation-delay: 4s;
        }

        .float-4 {
            bottom: 15%;
            right: 5%;
            font-size: 2.2em;
            color: var(--accent-blue);
            animation-delay: 6s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0.1;
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
                opacity: 0.3;
            }
        }

        /* Success badge */
        .success-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9em;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 5px 15px rgba(72, 187, 120, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .certificate-content {
                padding: 40px 30px;
            }

            .certificate-title {
                font-size: 2.5em;
            }

            .recipient-name {
                font-size: 2.8em;
            }

            .logo-section {
                gap: 20px;
            }

            .logo {
                width: 70px;
                height: 70px;
            }

            .certificate-footer {
                grid-template-columns: 1fr;
                gap: 30px;
                text-align: center;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 250px;
                justify-content: center;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .action-buttons {
                display: none;
            }

            .certificate-wrapper {
                margin: 0;
                max-width: 100%;
            }

            .certificate-container {
                box-shadow: none;
            }

            .success-badge {
                display: none;
            }
        }

        /* Loading animation for images */
        .logo {
            opacity: 0;
            animation: imageLoad 0.8s ease-out 0.3s forwards;
        }

        @keyframes imageLoad {
            to { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="certificate-wrapper">
        <div class="certificate-container">
            <!-- Success badge -->
            <div class="success-badge">
                <i class="fas fa-check-circle"></i>
                <span>Verified Certificate</span>
            </div>

            <div class="certificate-border">
                <div class="certificate-content">
                    <!-- Floating decorative elements -->
                    <i class="fas fa-star floating-element float-1"></i>
                    <i class="fas fa-code floating-element float-2"></i>
                    <i class="fas fa-trophy floating-element float-3"></i>
                    <i class="fas fa-medal floating-element float-4"></i>

                    <!-- Header -->
                    <div class="certificate-header">
                        <div class="logo-section">
                            <div class="logo-container">
                                <img src="python.png" alt="Python Logo" class="logo">
                            </div>
                            <div class="logo-container">
                                <img src="pysphere.png" alt="PySphere Logo" class="logo">
                            </div>
                        </div>
                        
                        <h1 class="certificate-title">Certificate of Excellence</h1>
                        <p class="certificate-subtitle">Professional Python Programming Certification</p>
                    </div>

                    <!-- Body -->
                    <div class="certificate-body">
                        <div class="awarded-section">
                            <p class="awarded-text">This prestigious certificate is proudly awarded to</p>
                            
                            <h2 class="recipient-name"><?php echo htmlspecialchars($studentName); ?></h2>
                            
                            <div class="completion-text">
                                for demonstrating exceptional proficiency and successfully completing the comprehensive
                                <span class="course-highlight">Basic Python Programming Training</span>
                                conducted by PySphere Training Institute, mastering fundamental programming concepts,
                                data structures, algorithms, and practical application development.
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="certificate-footer">
                        <div class="footer-section">
                            <div class="info-badge">
                                <strong>Certificate ID</strong>
                                <?php echo htmlspecialchars($serialNumber); ?>
                            </div>
                        </div>
                        
                        <div class="footer-section signature-section">
                            <div class="signature-line"></div>
                            <div class="signature-text">PySphere Institute</div>
                            <div class="signature-subtitle">Authorized Certification Body</div>
                        </div>
                        
                        <div class="footer-section">
                            <div class="verification-qr">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div class="info-badge">
                                <strong>Issue Date</strong>
                                <?php echo $currentDate; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Action buttons -->
    <div class="action-buttons">
        <button onclick="downloadCertificate()" class="btn btn-primary">
            <i class="fas fa-download"></i>
            <span>Download Certificate</span>
        </button>
        <a href="index.html" class="btn btn-secondary">
            <i class="fas fa-search"></i>
            <span>Verify Another</span>
        </a>
        <button onclick="shareCertificate()" class="btn btn-secondary">
            <i class="fas fa-share-alt"></i>
            <span>Share Achievement</span>
        </button>
    </div>

    <script>
        // Enhanced certificate interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Add sparkle effect to certificate title
            addSparkleEffect();
            
            // Add hover effects to name
            const name = document.querySelector('.recipient-name');
            if (name) {
                name.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.02)';
                    this.style.transition = 'all 0.3s ease';
                });
                
                name.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            }
            
            // Add certificate load animation
            const certificate = document.querySelector('.certificate-container');
            certificate.style.opacity = '0';
            certificate.style.transform = 'scale(0.95) rotateX(10deg)';
            
            setTimeout(() => {
                certificate.style.transition = 'all 1s cubic-bezier(0.4, 0, 0.2, 1)';
                certificate.style.opacity = '1';
                certificate.style.transform = 'scale(1) rotateX(0deg)';
            }, 200);
        });

        // Download certificate function
        function downloadCertificate() {
            // Add download animation
            const btn = event.target.closest('.btn');
            btn.style.transform = 'scale(0.95)';
            setTimeout(() => {
                btn.style.transform = 'scale(1)';
            }, 150);
            
            // Trigger print
            window.print();
        }

        // Share certificate function
        function shareCertificate() {
            const name = "<?php echo htmlspecialchars($studentName); ?>";
            const text = `🎉 I've successfully completed the Basic Python Programming Training by PySphere! 🐍\n\nCertificate ID: <?php echo htmlspecialchars($serialNumber); ?>\n\n#Python #Programming #PySphere #Achievement`;
            
            if (navigator.share) {
                navigator.share({
                    title: 'Python Certificate Achievement',
                    text: text,
                    url: window.location.href
                });
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(text).then(() => {
                    showNotification('Achievement details copied to clipboard!');
                });
            }
        }

        // Add sparkle effect
        function addSparkleEffect() {
            const title = document.querySelector('.certificate-title');
            if (!title) return;
            
            setInterval(() => {
                const sparkle = document.createElement('div');
                sparkle.style.cssText = `
                    position: absolute;
                    width: 4px;
                    height: 4px;
                    background: gold;
                    border-radius: 50%;
                    pointer-events: none;
                    animation: sparkle 1s ease-out forwards;
                    left: ${Math.random() * title.offsetWidth}px;
                    top: ${Math.random() * title.offsetHeight}px;
                `;
                
                const sparkleKeyframes = `
                    @keyframes sparkle {
                        0% { opacity: 0; transform: scale(0); }
                        50% { opacity: 1; transform: scale(1); }
                        100% { opacity: 0; transform: scale(0); }
                    }
                `;
                
                if (!document.querySelector('#sparkle-styles')) {
                    const style = document.createElement('style');
                    style.id = 'sparkle-styles';
                    style.textContent = sparkleKeyframes;
                    document.head.appendChild(style);
                }
                
                title.appendChild(sparkle);
                
                setTimeout(() => {
                    sparkle.remove();
                }, 1000);
            }, 2000);
        }

        // Show notification
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #48bb78, #38a169);
                color: white;
                padding: 15px 25px;
                border-radius: 10px;
                font-weight: 600;
                z-index: 1000;
                animation: slideInNotification 0.3s ease-out;
            `;
            notification.textContent = message;
            
            const notificationKeyframes = `
                @keyframes slideInNotification {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
            `;
            
            if (!document.querySelector('#notification-styles')) {
                const style = document.createElement('style');
                style.id = 'notification-styles';
                style.textContent = notificationKeyframes;
                document.head.appendChild(style);
            }
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideInNotification 0.3s ease-out reverse';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case 'p':
                        e.preventDefault();
                        downloadCertificate();
                        break;
                    case 's':
                        e.preventDefault();
                        shareCertificate();
                        break;
                }
            }
        });

        // Add certificate validation animation
        setTimeout(() => {
            const badge = document.querySelector('.success-badge');
            if (badge) {
                badge.style.animation = 'pulse 2s infinite, slideInFromRight 0.8s ease-out';
            }
        }, 1000);

        // Add final style for slide in animation
        const additionalStyles = `
            @keyframes slideInFromRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
        `;
        
        const styleSheet = document.createElement('style');
        styleSheet.textContent = additionalStyles;
        document.head.appendChild(styleSheet);
    </script>
</body>
</html>