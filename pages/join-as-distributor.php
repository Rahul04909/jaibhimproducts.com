<?php
/**
 * Jai Bhim Products – Join as Distributor Page
 * Bilingual Distributor / Associate Application Form
 */

// Calculate base URL if not already defined
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $domain = $_SERVER['HTTP_HOST'];
    $script_dir = str_replace('\\', '/', dirname(dirname(__FILE__)));
    $doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $script_dir_norm = strtolower($script_dir);
    $doc_root_norm = strtolower($doc_root);
    if (strpos($script_dir_norm, $doc_root_norm) === 0) {
        $relative_path = substr($script_dir, strlen($doc_root));
    } else {
        $relative_path = dirname($_SERVER['SCRIPT_NAME']);
    }
    $base_url = $protocol . $domain . '/' . ltrim($relative_path, '/');
    $base_url = rtrim($base_url, '/\\') . '/';
    define('BASE_URL', $base_url);
}

$page_title = "Join as Distributor – MLM Business Opportunity";
include_once dirname(__DIR__) . '/includes/header.php';
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/distributor.css">

<main class="unm-distributor-page">

    <!-- ─── HERO MASTHEAD ─────────────────────────────────── -->
    <section class="unm-dist-hero">
        <div class="unm-dist-hero-overlay"></div>
        <div class="unm-dist-hero-inner">
            <p class="unm-dist-hero-tagline-en">
                Be Educated &nbsp;•&nbsp; Be Entrepreneurial &nbsp;•&nbsp; Be Empowered
            </p>
            <p class="unm-dist-hero-tagline-hi">
                शिक्षित बनें • उद्यमी बनें • सशक्त बनें
            </p>
            <h1 class="unm-dist-hero-title">Jai Bhim Products Pvt. Ltd.</h1>
            <p class="unm-dist-hero-sub">Distributor / Associate Application</p>
            <p class="unm-dist-hero-sub-hi">वितरक / सहयोगी आवेदन पत्र</p>
            <p class="unm-dist-hero-motto">"Towards Social Dignity Through Economic Empowerment"</p>
            <p class="unm-dist-hero-motto-hi">"आर्थिक सशक्तिकरण के माध्यम से सामाजिक सम्मान की ओर"</p>
        </div>
    </section>

    <!-- ─── COMPANY INFO ──────────────────────────────────── -->
    <section class="unm-dist-info">
        <div class="unm-dist-info-inner">
            <div class="unm-dist-info-card">
                <svg class="unm-dist-info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                <div>
                    <strong>Registered Office:</strong><br>
                    G-44, 1st Floor, Capital Galleria, Bhiwadi – 301019,<br>
                    Distt. Khairthal-Tijara (Rajasthan), India
                </div>
            </div>
            <div class="unm-dist-info-card">
                <svg class="unm-dist-info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.18 2 2 0 0 1 3.59 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.56a16 16 0 0 0 5.72 5.72l.92-.93a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
                <div>
                    <strong>Contact:</strong><br>
                    <a href="tel:+919353458953">+91-9353458953</a> |
                    <a href="mailto:jaibhimproducts@gmail.com">jaibhimproducts@gmail.com</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── APPLICATION FORM ──────────────────────────────── -->
    <section class="unm-dist-form-section">
        <div class="unm-dist-form-inner">

            <div class="unm-dist-form-header">
                <h2>Distributor / Associate Application Form</h2>
                <span class="unm-dist-form-header-hi">वितरक / सहयोगी आवेदन पत्र</span>
            </div>

            <form class="unm-dist-form" id="distributorForm" action="#" method="POST" enctype="multipart/form-data">

                <!-- ── OFFICE USE ── -->
                <div class="unm-form-block">
                    <h3 class="unm-form-block-title">Membership Details &nbsp;<span class="unm-form-block-title-hi">(कार्यालय द्वारा भरा जाए)</span></h3>
                    <div class="unm-form-row two-cols">
                        <div class="unm-form-group">
                            <label>Membership No. <span class="field-hi">(सदस्यता संख्या)</span> <span class="office-use">Office Use</span></label>
                            <input type="text" name="membership_no" placeholder="Office use only">
                        </div>
                        <div class="unm-form-group">
                            <label>Sponsor ID <span class="field-hi">(प्रायोजक आईडी)</span> <span class="office-use">Office Use</span></label>
                            <input type="text" name="sponsor_id" placeholder="Office use only">
                        </div>
                    </div>
                    <div class="unm-form-row two-cols">
                        <div class="unm-form-group">
                            <label>Sponsor Name <span class="field-hi">(प्रायोजक का नाम)</span></label>
                            <input type="text" name="sponsor_name" placeholder="Enter sponsor name / प्रायोजक का नाम दर्ज करें">
                        </div>
                        <div class="unm-form-group">
                            <label>Joining Date <span class="field-hi">(ज्वाइनिंग दिनांक)</span></label>
                            <input type="date" name="joining_date">
                        </div>
                    </div>
                </div>

                <!-- ── PERSONAL DETAILS ── -->
                <div class="unm-form-block">
                    <h3 class="unm-form-block-title">Applicant's Personal Details &nbsp;<span class="unm-form-block-title-hi">(आवेदक की व्यक्तिगत जानकारी)</span></h3>

                    <div class="unm-form-row two-cols">
                        <div class="unm-form-group">
                            <label>Name <span class="field-hi">(नाम)</span> <span class="required">*</span></label>
                            <input type="text" name="applicant_name" placeholder="Full name / पूरा नाम" required>
                        </div>
                        <div class="unm-form-group">
                            <label>S/W/o of <span class="field-hi">(पति/पिता/पति का नाम)</span> <span class="required">*</span></label>
                            <input type="text" name="father_husband_name" placeholder="Father / Husband name" required>
                        </div>
                    </div>

                    <div class="unm-form-row four-cols">
                        <div class="unm-form-group">
                            <label>Date of Birth <span class="field-hi">(जन्म तिथि)</span> <span class="required">*</span></label>
                            <input type="date" name="dob" required>
                        </div>
                        <div class="unm-form-group">
                            <label>Gender <span class="field-hi">(लिंग)</span> <span class="required">*</span></label>
                            <select name="gender" required>
                                <option value="">Select / चुनें</option>
                                <option value="male">Male / पुरुष</option>
                                <option value="female">Female / महिला</option>
                                <option value="other">Other / अन्य</option>
                            </select>
                        </div>
                        <div class="unm-form-group">
                            <label>Marital Status <span class="field-hi">(वैवाहिक स्थिति)</span></label>
                            <select name="marital_status">
                                <option value="">Select / चुनें</option>
                                <option value="single">Single / अविवाहित</option>
                                <option value="married">Married / विवाहित</option>
                                <option value="divorced">Divorced / तलाकशुदा</option>
                                <option value="widowed">Widowed / विधवा/विधुर</option>
                            </select>
                        </div>
                        <div class="unm-form-group">
                            <label>Qualification <span class="field-hi">(शैक्षिक योग्यता)</span></label>
                            <input type="text" name="qualification" placeholder="e.g. Graduate / स्नातक">
                        </div>
                    </div>

                    <div class="unm-form-row two-cols">
                        <div class="unm-form-group">
                            <label>Occupation <span class="field-hi">(व्यवसाय)</span></label>
                            <input type="text" name="occupation" placeholder="Current occupation / वर्तमान व्यवसाय">
                        </div>
                        <div class="unm-form-group">
                            <label>Mobile No. <span class="field-hi">(मोबाइल नंबर)</span> <span class="required">*</span></label>
                            <input type="tel" name="mobile" placeholder="+91XXXXXXXXXX" required>
                        </div>
                    </div>

                    <div class="unm-form-row two-cols">
                        <div class="unm-form-group">
                            <label>WhatsApp No. <span class="field-hi">(व्हाट्सएप नंबर)</span></label>
                            <input type="tel" name="whatsapp" placeholder="+91XXXXXXXXXX">
                        </div>
                        <div class="unm-form-group">
                            <label>E-mail ID <span class="field-hi">(ईमेल)</span> <span class="required">*</span></label>
                            <input type="email" name="email" placeholder="your@email.com" required>
                        </div>
                    </div>

                    <div class="unm-form-group">
                        <label>Present Address <span class="field-hi">(वर्तमान पता)</span> <span class="required">*</span></label>
                        <textarea name="address" rows="2" placeholder="Full address / पूरा पता" required></textarea>
                    </div>

                    <div class="unm-form-row four-cols">
                        <div class="unm-form-group">
                            <label>Tehsil <span class="field-hi">(तहसील)</span></label>
                            <input type="text" name="tehsil" placeholder="Tehsil">
                        </div>
                        <div class="unm-form-group">
                            <label>District <span class="field-hi">(जिला)</span> <span class="required">*</span></label>
                            <input type="text" name="district" placeholder="District" required>
                        </div>
                        <div class="unm-form-group">
                            <label>PIN Code <span class="field-hi">(पिन कोड)</span> <span class="required">*</span></label>
                            <input type="text" name="pincode" placeholder="XXXXXX" pattern="[0-9]{6}" required>
                        </div>
                        <div class="unm-form-group">
                            <label>State <span class="field-hi">(राज्य)</span> <span class="required">*</span></label>
                            <input type="text" name="state" placeholder="State" required>
                        </div>
                    </div>
                </div>

                <!-- ── KYC DETAILS ── -->
                <div class="unm-form-block">
                    <h3 class="unm-form-block-title">Identification Details (KYC) &nbsp;<span class="unm-form-block-title-hi">(पहचान विवरण)</span></h3>

                    <div class="unm-form-row two-cols">
                        <div class="unm-form-group">
                            <label>Aadhaar No. <span class="field-hi">(आधार संख्या)</span> <span class="required">*</span></label>
                            <input type="text" name="aadhaar" placeholder="XXXX XXXX XXXX" pattern="[0-9]{12}" required>
                        </div>
                        <div class="unm-form-group">
                            <label>PAN No. <span class="field-hi">(पैन संख्या)</span></label>
                            <input type="text" name="pan" placeholder="ABCDE1234F" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}">
                        </div>
                    </div>

                    <div class="unm-form-row two-cols">
                        <div class="unm-form-group">
                            <label>Bank Name <span class="field-hi">(बैंक का नाम)</span> <span class="required">*</span></label>
                            <input type="text" name="bank_name" placeholder="Bank name" required>
                        </div>
                        <div class="unm-form-group">
                            <label>Account Holder Name <span class="field-hi">(खाताधारक का नाम)</span> <span class="required">*</span></label>
                            <input type="text" name="account_holder" placeholder="As per bank records" required>
                        </div>
                    </div>

                    <div class="unm-form-row three-cols">
                        <div class="unm-form-group">
                            <label>Bank Account No. <span class="field-hi">(खाता संख्या)</span> <span class="required">*</span></label>
                            <input type="text" name="account_no" placeholder="XXXXXXXXXX" required>
                        </div>
                        <div class="unm-form-group">
                            <label>IFSC Code <span class="field-hi">(आईएफएससी कोड)</span> <span class="required">*</span></label>
                            <input type="text" name="ifsc" placeholder="ABCD0123456" pattern="[A-Z]{4}0[A-Z0-9]{6}" required>
                        </div>
                        <div class="unm-form-group">
                            <label>UPI ID <span class="field-hi">(यूपीआई आईडी)</span></label>
                            <input type="text" name="upi" placeholder="username@upi">
                        </div>
                    </div>

                    <div class="unm-form-row two-cols">
                        <div class="unm-form-group">
                            <label>Branch <span class="field-hi">(शाखा)</span></label>
                            <input type="text" name="branch" placeholder="Branch name">
                        </div>
                        <div class="unm-form-group">
                            <label>UPI ID <span class="field-hi">(यूपीआई आईडी - वैकल्पिक)</span></label>
                            <input type="text" name="upi_alt" placeholder="username@upi">
                        </div>
                    </div>
                </div>

                <!-- ── NOMINEE DETAILS ── -->
                <div class="unm-form-block">
                    <h3 class="unm-form-block-title">Nominee Details &nbsp;<span class="unm-form-block-title-hi">(नामांकित व्यक्ति का विवरण)</span></h3>

                    <div class="unm-form-row four-cols">
                        <div class="unm-form-group">
                            <label>Nominee Name <span class="field-hi">(नाम)</span> <span class="required">*</span></label>
                            <input type="text" name="nominee_name" placeholder="Full name" required>
                        </div>
                        <div class="unm-form-group">
                            <label>Relationship <span class="field-hi">(संबंध)</span> <span class="required">*</span></label>
                            <input type="text" name="nominee_relation" placeholder="e.g. Spouse / पति/पत्नी" required>
                        </div>
                        <div class="unm-form-group">
                            <label>DOB <span class="field-hi">(जन्म तिथि)</span></label>
                            <input type="date" name="nominee_dob">
                        </div>
                        <div class="unm-form-group">
                            <label>Mobile No. <span class="field-hi">(मोबाइल)</span></label>
                            <input type="tel" name="nominee_mobile" placeholder="+91XXXXXXXXXX">
                        </div>
                    </div>
                </div>

                <!-- ── DECLARATION ── -->
                <div class="unm-form-block">
                    <h3 class="unm-form-block-title">Declaration &nbsp;<span class="unm-form-block-title-hi">(घोषणा)</span></h3>

                    <div class="unm-form-declaration-text">
                        <p>I, <span class="declaration-name-placeholder">______________________________________________</span>, hereby declare that:</p>
                        <p class="declaration-name-placeholder-hi">मैं, ______________________________________________, यह घोषणा करता/करती हूँ कि:</p>
                    </div>

                    <div class="unm-form-checkbox-group">
                        <label class="unm-form-checkbox">
                            <input type="checkbox" name="declare_1" required>
                            <span class="unm-form-checkbox-custom"></span>
                            <span class="unm-form-checkbox-text">
                                1. All information provided by me is true, correct, and complete.
                                <span class="field-hi">मेरे द्वारा दी गई सभी जानकारी सत्य, सही और पूर्ण है।</span>
                            </span>
                        </label>
                        <label class="unm-form-checkbox">
                            <input type="checkbox" name="declare_2" required>
                            <span class="unm-form-checkbox-custom"></span>
                            <span class="unm-form-checkbox-text">
                                2. I have read, understood, and agreed to all policies, rules, and terms &amp; conditions of Jai Bhim Products Pvt. Ltd.
                                <span class="field-hi">मैंने जय भीम प्रोडक्ट्स प्राइवेट लिमिटेड की सभी नीतियों, नियमों और शर्तों को पढ़, समझ और स्वीकार कर लिया है।</span>
                            </span>
                        </label>
                        <label class="unm-form-checkbox">
                            <input type="checkbox" name="declare_3" required>
                            <span class="unm-form-checkbox-custom"></span>
                            <span class="unm-form-checkbox-text">
                                3. I shall not engage in any false representation, misleading promotion, or unlawful activity.
                                <span class="field-hi">मैं किसी भी प्रकार की गलत प्रस्तुति, भ्रामक प्रचार या अवैध गतिविधि में शामिल नहीं होऊंगा/होऊंगी।</span>
                            </span>
                        </label>
                        <label class="unm-form-checkbox">
                            <input type="checkbox" name="declare_4" required>
                            <span class="unm-form-checkbox-custom"></span>
                            <span class="unm-form-checkbox-text">
                                4. My income shall be derived solely from product sales and according to the Company's authorized marketing plan.
                                <span class="field-hi">मेरी आय केवल उत्पाद बिक्री और कंपनी की अधिकृत मार्केटिंग योजना के अनुसार होगी।</span>
                            </span>
                        </label>
                        <label class="unm-form-checkbox">
                            <input type="checkbox" name="declare_5" required>
                            <span class="unm-form-checkbox-custom"></span>
                            <span class="unm-form-checkbox-text">
                                5. The Company does not guarantee any fixed income, employment, or return on investment.
                                <span class="field-hi">कंपनी किसी भी निश्चित आय, रोजगार या निवेश पर रिटर्न की गारंटी नहीं देती है।</span>
                            </span>
                        </label>
                        <label class="unm-form-checkbox">
                            <input type="checkbox" name="declare_6" required>
                            <span class="unm-form-checkbox-custom"></span>
                            <span class="unm-form-checkbox-text">
                                6. I shall comply with the Consumer Protection (Direct Selling) Rules, 2021 and the Company's Code of Conduct.
                                <span class="field-hi">मैं उपभोक्ता संरक्षण (प्रत्यक्ष बिक्री) नियम, 2021 और कंपनी के आचार संहिता का पालन करूंगा/करूंगी।</span>
                            </span>
                        </label>
                    </div>
                </div>

                <!-- ── TERMS & CONDITIONS ── -->
                <div class="unm-form-block">
                    <h3 class="unm-form-block-title">Terms &amp; Conditions &nbsp;<span class="unm-form-block-title-hi">(नियम एवं शर्तें)</span></h3>
                    <div class="unm-form-terms">
                        <ol>
                            <li><strong>Voluntary Enrollment:</strong> I am joining Jai Bhim Products as an Independent Distributor / Direct Seller of my own free will, without any pressure, coercion, or misrepresentation by any person, sponsor, or organization.
                            <span class="field-hi">मैं अपनी स्वतंत्र इच्छा से जय भीम प्रोडक्ट्स में एक स्वतंत्र वितरक/प्रत्यक्ष विक्रेता के रूप में शामिल हो रहा/रही हूँ।</span></li>

                            <li><strong>No Employment Relationship:</strong> I understand that Jai Bhim Products Pvt. Ltd. does not provide employment. I am not an employee or agent of the Company. I am an independent business associate and shall be solely responsible for my business activities, taxes, and legal compliance. Income shall be payable only as per actual product sales and the Company's authorized compensation plan.
                            <span class="field-hi">मैं समझता/समझती हूँ कि कंपनी रोजगार प्रदान नहीं करती। मैं एक स्वतंत्र व्यावसायिक सहयोगी हूँ।</span></li>

                            <li><strong>Payment Made:</strong> All payment made after applicable of income tax law under section 194 H.
                            <span class="field-hi">सभी भुगतान आयकर कानून की धारा 194H के अंतर्गत लागू कर के पश्चात किए जाएंगे।</span></li>

                            <li><strong>Understanding of the Business Model:</strong> I fully understand the Company's organizational structure and Direct Selling / Multi-Level Marketing (MLM) business model. I acknowledge that my earnings depend entirely on my personal sales, team performance, and the Company's authorized sales compensation plan, and not merely on the recruitment of new members.
                            <span class="field-hi">मैं कंपनी के संगठनात्मक ढांचे और प्रत्यक्ष बिक्री/मल्टी-लेवल मार्केटिंग व्यवसाय मॉडल को पूरी तरह समझता/समझती हूँ।</span></li>

                            <li><strong>No False Promises:</strong> I confirm that no sponsor, team leader, or Company representative has made any false promise or guarantee regarding income, rewards, or employment.
                            <span class="field-hi">मैं पुष्टि करता/करती हूँ कि किसी भी प्रायोजक, टीम लीडर या कंपनी प्रतिनिधि ने आय, पुरस्कार या रोजगार के बारे में कोई झूठा वादा नहीं किया है।</span></li>

                            <li><strong>Compliance with Policies:</strong> I agree to comply with the Company's Code of Conduct, business rules, policies, and procedures. I shall not participate in any unethical, misleading, or illegal promotional activities.
                            <span class="field-hi">मैं कंपनी के आचार संहिता, व्यावसायिक नियमों, नीतियों और प्रक्रियाओं का पालन करने के लिए सहमत हूँ।</span></li>

                            <li><strong>Authenticity of Information:</strong> I declare that all information and documents submitted by me are true, accurate, and authentic to the best of my knowledge and belief.
                            <span class="field-hi">मैं घोषणा करता/करती हूँ कि मेरे द्वारा प्रस्तुत सभी जानकारी और दस्तावेज मेरी जानकारी और विश्वास के अनुसार सत्य, सटीक और प्रामाणिक हैं।</span></li>

                            <li><strong>Acceptance:</strong> I have read, understood, and accepted the Company's policies, official compensation plan, and product information available on its official website and authorized materials.
                            <span class="field-hi">मैंने कंपनी की नीतियों, आधिकारिक क्षतिपूर्ति योजना और उत्पाद जानकारी को पढ़, समझ और स्वीकार कर लिया है।</span></li>

                            <li><strong>Independent Status:</strong> The member shall work as an Independent Distributor.
                            <span class="field-hi">सदस्य एक स्वतंत्र वितरक के रूप में कार्य करेगा।</span></li>

                            <li><strong>Mandatory KYC:</strong> Submission of valid KYC documents is mandatory.
                            <span class="field-hi">वैध केवाईसी दस्तावेज जमा करना अनिवार्य है।</span></li>

                            <li><strong>Policy Amendments:</strong> The Company reserves the right to amend its policies and procedures from time to time.
                            <span class="field-hi">कंपनी समय-समय पर अपनी नीतियों और प्रक्रियाओं में संशोधन करने का अधिकार सुरक्षित रखती है।</span></li>

                            <li><strong>Jurisdiction:</strong> In case of any dispute, the jurisdiction shall be Bhiwadi, Rajasthan, India.
                            <span class="field-hi">किसी भी विवाद की स्थिति में क्षेत्राधिकार भिवाड़ी, राजस्थान, भारत होगा।</span></li>
                        </ol>
                    </div>

                    <label class="unm-form-checkbox" style="margin-top: 20px;">
                        <input type="checkbox" name="accept_terms" required>
                        <span class="unm-form-checkbox-custom"></span>
                        <span class="unm-form-checkbox-text">
                            I have read and accepted all the above Terms &amp; Conditions.
                            <span class="field-hi">मैंने उपरोक्त सभी नियमों एवं शर्तों को पढ़ लिया है और स्वीकार करता/करती हूँ।</span>
                        </span>
                    </label>
                </div>

                <!-- ── REQUIRED DOCUMENTS ── -->
                <div class="unm-form-block">
                    <h3 class="unm-form-block-title">Required Documents &nbsp;<span class="unm-form-block-title-hi">(आवश्यक दस्तावेज)</span></h3>
                    <div class="unm-form-docs-grid">
                        <label class="unm-form-checkbox">
                            <input type="checkbox" name="doc_aadhaar">
                            <span class="unm-form-checkbox-custom"></span>
                            <span class="unm-form-checkbox-text">Aadhaar Card <span class="field-hi">(आधार कार्ड)</span></span>
                        </label>
                        <label class="unm-form-checkbox">
                            <input type="checkbox" name="doc_pan">
                            <span class="unm-form-checkbox-custom"></span>
                            <span class="unm-form-checkbox-text">PAN Card <span class="field-hi">(पैन कार्ड)</span></span>
                        </label>
                        <label class="unm-form-checkbox">
                            <input type="checkbox" name="doc_bank">
                            <span class="unm-form-checkbox-custom"></span>
                            <span class="unm-form-checkbox-text">Bank Passbook / Cancelled Cheque <span class="field-hi">(बैंक पासबुक / रद्द चेक)</span></span>
                        </label>
                        <label class="unm-form-checkbox">
                            <input type="checkbox" name="doc_photo">
                            <span class="unm-form-checkbox-custom"></span>
                            <span class="unm-form-checkbox-text">Passport Size Photographs <span class="field-hi">(पासपोर्ट साइज फोटो)</span></span>
                        </label>
                    </div>

                    <div class="unm-form-upload">
                        <label>Upload Documents <span class="field-hi">(दस्तावेज अपलोड करें)</span></label>
                        <input type="file" name="documents[]" multiple accept="image/*,.pdf">
                        <p class="unm-form-upload-hint">Accepted: JPG, PNG, PDF (Max 5MB each) / <span class="field-hi">स्वीकार्य: JPG, PNG, PDF (अधिकतम 5MB प्रत्येक)</span></p>
                    </div>
                </div>

                <!-- ── SIGNATURE ── -->
                <div class="unm-form-block">
                    <h3 class="unm-form-block-title">Signatures &nbsp;<span class="unm-form-block-title-hi">(हस्ताक्षर)</span></h3>
                    <div class="unm-form-row three-cols">
                        <div class="unm-form-group">
                            <label>Sponsor's Signature <span class="field-hi">(प्रायोजक के हस्ताक्षर)</span></label>
                            <div class="unm-form-signature-box">
                                <p class="unm-form-signature-placeholder">Sponsor's Signature</p>
                                <p class="unm-form-signature-placeholder-hi">प्रायोजक के हस्ताक्षर</p>
                                <hr>
                                <p class="unm-form-signature-label">Authorized Signatory</p>
                                <p class="unm-form-signature-label-hi">Jai Bhim Products Pvt. Ltd.</p>
                                <p class="unm-form-signature-label-hi">(अधिकृत हस्ताक्षरकर्ता)</p>
                            </div>
                        </div>
                        <div class="unm-form-group">
                            <label>Company Seal <span class="field-hi">(कंपनी की मोहर)</span></label>
                            <div class="unm-form-signature-box unm-form-seal-box">
                                <p class="unm-form-seal-placeholder">SEAL</p>
                                <p class="unm-form-seal-placeholder-hi">मोहर</p>
                            </div>
                        </div>
                        <div class="unm-form-group">
                            <label>Applicant's Signature <span class="field-hi">(आवेदक के हस्ताक्षर)</span> <span class="required">*</span></label>
                            <div class="unm-form-signature-box">
                                <p class="unm-form-signature-placeholder">Applicant's Signature</p>
                                <p class="unm-form-signature-placeholder-hi">आवेदक के हस्ताक्षर</p>
                                <hr>
                                <div class="unm-form-signature-fields">
                                    <div>
                                        <label>Date <span class="field-hi">(दिनांक)</span>:</label>
                                        <input type="date" name="signature_date" required>
                                    </div>
                                    <div>
                                        <label>Place <span class="field-hi">(स्थान)</span>:</label>
                                        <input type="text" name="signature_place" placeholder="City / शहर" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── SUBMIT ── -->
                <div class="unm-form-submit-wrap">
                    <button type="submit" class="unm-form-submit-btn">Submit Application <span class="field-hi">(आवेदन जमा करें)</span></button>
                    <button type="reset" class="unm-form-reset-btn">Reset <span class="field-hi">(रीसेट)</span></button>
                </div>

            </form>
        </div>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('distributorForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            // Collect all checked documents
            var docs = [];
            if (document.querySelector('input[name="doc_aadhaar"]:checked')) docs.push('Aadhaar');
            if (document.querySelector('input[name="doc_pan"]:checked')) docs.push('PAN');
            if (document.querySelector('input[name="doc_bank"]:checked')) docs.push('Bank');
            if (document.querySelector('input[name="doc_photo"]:checked')) docs.push('Photos');
            var applicantName = form.querySelector('input[name="applicant_name"]').value;
            if (applicantName) {
                document.querySelectorAll('.declaration-name-placeholder').forEach(function(el) {
                    el.textContent = applicantName;
                });
            }
            alert('Application submitted successfully! We will contact you soon.\n\n' +
                  'आवेदन सफलतापूर्वक जमा कर दिया गया है! हम शीघ्र ही आपसे संपर्क करेंगे।');
        });

        // Live preview of name in declaration
        form.querySelector('input[name="applicant_name"]').addEventListener('input', function() {
            var name = this.value || '______________________________________________';
            document.querySelectorAll('.declaration-name-placeholder').forEach(function(el) {
                el.textContent = name;
            });
        });
    }
});
</script>

<?php include_once dirname(__DIR__) . '/includes/footer.php'; ?>
</body>
</html>
