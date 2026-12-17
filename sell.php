<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell Your Device | Insight Forge</title>
    <meta name="description" content="Sell a used, faulty or dead iPhone or laptop to Insight Forge. Proof of ownership is required.">
    <meta name="theme-color" content="#e35f26">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="site.css">
    <link rel="stylesheet" href="pages.css">
    <script src="site.js"></script>
</head>
<body>
    <script>siteHeader();</script>

    <main id="main">
        <section class="page-hero">
            <h1>Sell your used or dead device</h1>
            <p>We buy used, faulty and dead iPhones, MacBooks and laptops. To protect every seller and buyer, we only buy devices you can prove are yours.</p>
            <div class="hero-actions">
                <a href="#sell-form" class="btn primary">START A REQUEST</a>
            </div>
        </section>

        <section class="block">
            <div class="wrap">
                <div class="section-head"><h2>How selling works</h2></div>
                <ol class="steps">
                    <li><span class="step-num">1</span><h3>Fill in the form</h3><p>Tell us about the device and press Send on WhatsApp.</p></li>
                    <li><span class="step-num">2</span><h3>Send your proof</h3><p>In the same chat, send photos of the device, your proof of ownership and a photo of your ID.</p></li>
                    <li><span class="step-num">3</span><h3>We make an offer</h3><p>We check your documents and the IMEI or serial number, then offer a price. You are free to decline.</p></li>
                    <li><span class="step-num">4</span><h3>Hand over and get paid</h3><p>We inspect the device when you hand it over, then pay you.</p></li>
                </ol>
            </div>
        </section>

        <section class="block alt" id="sell-form">
            <div class="wrap" style="max-width:880px;">
                <div class="section-head"><h2>Sell request form</h2><p>Fields marked * are required.</p></div>

                <div class="note">
                    <i class="fa fa-circle-info"></i>
                    <p><strong>Have these ready to send on WhatsApp after the form:</strong> photos of the device (front, back, screen and the serial label), your proof of ownership (receipt, invoice, warranty card or original box), and a photo of your ID or passport. Do not type your ID number into the form.</p>
                </div>

                <form class="form-card" id="sale-form" novalidate>
                    <h3>About you</h3>
                    <div class="field"><label for="s-name">Full name (as on your ID) *</label><input type="text" id="s-name" name="name" autocomplete="name" required></div>
                    <div class="field-row">
                        <div class="field"><label for="s-phone">Phone / WhatsApp *</label><input type="tel" id="s-phone" name="phone" autocomplete="tel" required></div>
                        <div class="field"><label for="s-email">Email *</label><input type="email" id="s-email" name="email" autocomplete="email" required></div>
                    </div>

                    <h3>About the device</h3>
                    <div class="field-row">
                        <div class="field"><label for="s-type">Device type *</label>
                            <select id="s-type" name="deviceType" required>
                                <option value="">Choose one</option>
                                <option>iPhone</option><option>iPad</option><option>MacBook</option>
                                <option>Windows laptop</option><option>Other laptop</option>
                            </select></div>
                        <div class="field"><label for="s-model">Brand and model *</label><input type="text" id="s-model" name="model" placeholder="e.g. iPhone 12, 128GB" required></div>
                    </div>
                    <div class="field-row">
                        <div class="field"><label for="s-serial">IMEI (phones) or serial number (laptops) *</label><input type="text" id="s-serial" name="serial" required>
                            <p class="hint-text">Phones: dial *#06#. Laptops: look under the device or in system settings.</p></div>
                        <div class="field"><label for="s-year">Year bought *</label><input type="text" id="s-year" name="yearBought" inputmode="numeric" maxlength="4" required></div>
                    </div>
                    <div class="field"><label for="s-cond">Condition *</label>
                        <select id="s-cond" name="condition" required>
                            <option value="">Choose one</option>
                            <option>Used and working</option>
                            <option>Working, with cracks or damage</option>
                            <option>Faulty (some parts do not work)</option>
                            <option>Dead (does not switch on)</option>
                        </select></div>
                    <div class="field"><label for="s-fault">Describe the condition and any faults *</label><textarea id="s-fault" name="faultDescription" rows="3" required></textarea></div>
                    <div class="field"><label for="s-lock">Account lock status *</label>
                        <select id="s-lock" name="lockStatus" required>
                            <option value="">Choose one</option>
                            <option>Apple ID / Find My is removed</option>
                            <option>Apple ID / Find My is still on (I will remove it)</option>
                            <option>Google or BIOS / password lock is removed</option>
                            <option>There is a lock and I cannot remove it</option>
                            <option>Not applicable</option>
                        </select>
                        <p class="hint-text">Devices still locked to an account can be bought only after the real owner removes the lock.</p></div>
                    <fieldset class="field">
                        <legend>What comes with it?</legend>
                        <div class="check-row">
                            <label class="consent"><input type="checkbox" name="acc" value="Charger"><span>Charger</span></label>
                            <label class="consent"><input type="checkbox" name="acc" value="Original box"><span>Original box</span></label>
                            <label class="consent"><input type="checkbox" name="acc" value="Original receipt"><span>Original receipt</span></label>
                        </div>
                    </fieldset>
                    <div class="field-row">
                        <div class="field"><label for="s-price">Your asking price (optional)</label><input type="text" id="s-price" name="askingPrice" inputmode="numeric"></div>
                        <div class="field"><label for="s-hand">How will you hand it over? *</label>
                            <select id="s-hand" name="handover" required>
                                <option value="">Choose one</option>
                                <option>I will bring it to the shop</option>
                                <option>I need collection or courier</option>
                            </select></div>
                    </div>

                    <h3>Prove it is yours</h3>
                    <div class="field"><label for="s-proof-type">What proof of ownership will you send? *</label>
                        <select id="s-proof-type" name="proofType" required>
                            <option value="">Choose one</option>
                            <option>Purchase receipt or invoice in my name</option>
                            <option>Warranty card or original box with serial number</option>
                            <option>Official import or shop documents</option>
                            <option>Gift or inherited, with a signed letter</option>
                        </select></div>

                    <h3>Get paid</h3>
                    <div class="field"><label for="s-pay">M-Pesa number for payment *</label><input type="tel" id="s-pay" name="payoutPhone" required>
                        <p class="hint-text">Payment goes only to a number registered in the same name as your ID.</p></div>

                    <label class="consent"><input type="checkbox" name="owner" required>
                        <span>I confirm that I am the lawful owner of this device. It is not stolen, not blacklisted, not financed or leased, and the details I gave are true. I am 18 or older.</span></label>
                    <label class="consent"><input type="checkbox" name="verify" required>
                        <span>I agree that Insight Forge may check my documents and the device identity (IMEI or serial number), and may report a suspected stolen device to the authorities.</span></label>

                    <div class="form-actions">
                        <button type="submit" class="btn-solid">Send on WhatsApp <i class="fa-brands fa-whatsapp"></i></button>
                        <button type="button" class="btn-outline" id="sale-email">Send by email <i class="fa-regular fa-envelope"></i></button>
                    </div>
                    <p class="form-status" id="sale-status" role="status" aria-live="polite"></p>
                    <p class="hint-text">Your request is saved on our system and also sent via WhatsApp or email.</p>
                </form>
            </div>
        </section>
    </main>

    <script>siteFooter();</script>
    <script src="sell.js"></script>
</body>
</html>