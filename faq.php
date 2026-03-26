<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs - Sparkle Shine Car Wash</title>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 0;
        }
        
        /* Header Styles */
        header {
            background-color: #0066cc;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        
        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        /* FAQ Section */
        .faq-section {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: 30px;
        }
        
        .faq-item {
            margin-bottom: 25px;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
        }
        
        .faq-item:last-child {
            border-bottom: none;
        }
        
        .faq-question {
            font-size: 1.2rem;
            font-weight: 600;
            color: #0066cc;
            margin-bottom: 10px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .faq-question::after {
            content: '+';
            font-size: 1.5rem;
        }
        
        .faq-question.active::after {
            content: '-';
        }
        
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        
        .faq-answer.show {
            max-height: 300px;
        }
        
        
        
        .btn {
            display: inline-block;
            background-color: white;
            color: #0066cc;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 15px;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            background-color: #e6f2ff;
        }
        
        /* Responsive Styles */
        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }
            
            .faq-section {
                padding: 20px;
            }
            
            .faq-question {
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 480px) {
            h1 {
                font-size: 1.8rem;
            }
            
            .container {
                width: 95%;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <header>
        <div class="container">
            <h1>Frequently Asked Questions</h1>
            <p>Find answers to common questions about our car wash services</p>
        </div>
    </header>
    
    <main class="container">
        <section class="faq-section">
            <div class="faq-item">
                <div class="faq-question">What types of car wash services do you offer?</div>
                <div class="faq-answer">
                    <p>We offer three main service packages:</p>
                    <ul>
                        <li><strong>Basic Wash:</strong> Exterior wash, wheel cleaning, and towel dry</li>
                        <li><strong>Premium Wash:</strong> Includes basic wash plus wax application, tire shine, and interior vacuum</li>
                        <li><strong>Ultimate Wash:</strong> Full premium wash with interior detailing, window cleaning, and air freshener</li>
                    </ul>
                    <p>We also offer additional services like headlight restoration, clay bar treatment, and ceramic coating.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">How long does a car wash typically take?</div>
                <div class="faq-answer">
                    <p>Service times vary depending on the package:</p>
                    <ul>
                        <li>Basic Wash: 15-20 minutes</li>
                        <li>Premium Wash: 30-45 minutes</li>
                        <li>Ultimate Wash: 60-90 minutes</li>
                    </ul>
                    <p>During peak hours or if we're particularly busy, wait times may be slightly longer.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">Do I need to make an appointment?</div>
                <div class="faq-answer">
                    <p>Appointments are not required for our basic and premium wash services - you can simply drive in. However, we strongly recommend appointments for:</p>
                    <ul>
                        <li>Ultimate Wash packages</li>
                        <li>Any detailing services</li>
                        <li>Weekend visits</li>
                    </ul>
                    <p>Appointments help us serve you better and minimize your wait time.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">Is your car wash safe for all vehicle types?</div>
                <div class="faq-answer">
                    <p>Yes, our wash is safe for all vehicles including:</p>
                    <ul>
                        <li>Cars, SUVs, and trucks (up to 7'6" tall)</li>
                        <li>New vehicles with factory paint</li>
                        <li>Vehicles with aftermarket wraps or decals</li>
                        <li>Most classic cars (please inform our staff)</li>
                    </ul>
                    <p>We cannot accommodate vehicles with significant body damage, loose parts, or extremely lowered suspensions.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">What payment methods do you accept?</div>
                <div class="faq-answer">
                    <p>We accept all major payment methods:</p>
                    <ul>
                        <li>Cash</li>
                        <li>All major credit/debit cards (Visa, Mastercard, AMEX, Discover)</li>
                        <li>Mobile payments (Apple Pay, Google Pay)</li>
                        <li>Gift cards (purchased at our location)</li>
                    </ul>
                    <p>We do not accept personal checks or cryptocurrency.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">Do you offer membership or loyalty programs?</div>
                <div class="faq-answer">
                    <p>Yes! Our Sparkle Club membership offers great benefits:</p>
                    <ul>
                        <li>Unlimited basic washes for a monthly fee</li>
                        <li>20% off premium and ultimate services</li>
                        <li>Free vacuum use anytime</li>
                        <li>Priority service lane</li>
                        <li>Bonus services every 5th wash</li>
                    </ul>
                    <p>We also have a punch card system where you get a free basic wash after 10 paid washes.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">What's your bad weather policy?</div>
                <div class="faq-answer">
                    <p>We remain open in most weather conditions except:</p>
                    <ul>
                        <li>When temperatures drop below 20°F (-7°C)</li>
                        <li>During heavy snowstorms or ice conditions</li>
                        <li>If there's a tornado warning or hurricane conditions</li>
                    </ul>
                    <p>During light rain, we remain open and actually recommend washing your car as rainwater contains contaminants that can damage your paint.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">How often should I get my car washed?</div>
                <div class="faq-answer">
                    <p>We recommend the following wash frequency:</p>
                    <ul>
                        <li><strong>Basic Wash:</strong> Every 1-2 weeks</li>
                        <li><strong>Premium Wash:</strong> Every 2-4 weeks</li>
                        <li><strong>Ultimate Wash:</strong> Every 1-3 months</li>
                    </ul>
                    <p>More frequent washing may be needed if you:</p>
                    <ul>
                        <li>Live near the ocean (salt air)</li>
                        <li>Drive on dirt roads regularly</li>
                        <li>Park under trees</li>
                        <li>Experience winter road salt</li>
                    </ul>
                </div>
            </div>
        </section>
        
       
    </main>
    
    <script>
        // FAQ Accordion Functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const answer = question.nextElementSibling;
                question.classList.toggle('active');
                answer.classList.toggle('show');
                
                // Close other open answers
                document.querySelectorAll('.faq-question').forEach(q => {
                    if (q !== question) {
                        q.classList.remove('active');
                        q.nextElementSibling.classList.remove('show');
                    }
                });
            });
        });
    </script>

      <?php include 'footer.php'; ?>
</body>
</html>