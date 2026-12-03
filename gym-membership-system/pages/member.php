<?php
require '../config/database.php';
?>
<!-- For Registering new Member -->
<!DOCTYPE html>
<html>
<head>
    <title>Main Page</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        
        <div class="mid-box">
            

            <div class="main-content">
                <div class="box1">
                    <h5></h5>
                    <h1>Register New Member</h1>
                </div>


                <form class="member-form" method="post">
                    <section class="box2 member-form-section">
                        <div class="form-section-heading">
                            <h5>MEMBER DETAILS</h5>
                            <h2>Personal Information</h2>
                            <p>Enter the member's contact and personal details.</p>
                        </div>
                        <div class="member-form-grid">
                            <label class="member-field">
                                <span>First Name</span>
                                <input type="text" name="first_name" placeholder="e.g. Alex" autocomplete="given-name" required>
                            </label>
                            <label class="member-field">
                                <span>Last Name</span>
                                <input type="text" name="last_name" placeholder="e.g. Santos" autocomplete="family-name" required>
                            </label>
                            <label class="member-field">
                                <span>Age</span>
                                <input type="number" name="age" placeholder="Enter age" min="1" max="120" required>
                            </label>
                            <label class="member-field">
                                <span>Gender</span>
                                <select name="gender" required>
                                    <option value="">Select gender</option>
                                    <option value="female">Female</option>
                                    <option value="male">Male</option>
                                    <option value="other">Other</option>
                                </select>
                            </label>
                            <label class="member-field">
                                <span>Email Address</span>
                                <input type="email" name="email" placeholder="name@example.com" autocomplete="email" required>
                            </label>
                            <label class="member-field">
                                <span>Phone Number</span>
                                <input type="tel" name="phone" placeholder="Enter phone number" autocomplete="tel" required>
                            </label>
                            <label class="member-field member-field-wide">
                                <span>Address</span>
                                <input type="text" name="address" placeholder="Street, city, and province" autocomplete="street-address" required>
                            </label>
                        </div>
                    </section>

                    <section class="box3 member-form-section">
                        <div class="form-section-heading">
                            <h5>MEMBERSHIP</h5>
                            <h2>Plan &amp; Payment</h2>
                            <p>Choose the membership and how it will be paid.</p>
                        </div>
                        <div class="member-form-grid">
                            <label class="member-field">
                                <span>Membership Plan</span>
                                <select name="membership_plan" required>
                                    <option value="">Select a membership plan</option>
                                    <option value="basic">Bronze - 50 Pesos</option>
                                    <option value="premium">Silver - 150 Pesos</option>
                                    <option value="gold">Gold - 500 Pesos</option>
                                </select>
                            </label>
                            <label class="member-field">
                                <span>Payment Method</span>
                                <select name="payment_method" required>
                                    <option value="">Select a payment method</option>
                                    <option value="cash">Cash</option>
                                    <option value="gcash">GCash</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                </select>
                            </label>
                        </div>
                    </section>

                    <div class="member-form-actions">
                        <a class="member-back" href="../index.php">Back</a>
                        <button class="member-submit" type="submit">Submit Registration</button>
                    </div>
                    
                </form>

            </div>
        
        </div>
    </div>
</body>
</html>