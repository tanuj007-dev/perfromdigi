const fs = require('fs');
let content = fs.readFileSync('requirements.php', 'utf8');

// 1. Add Payment & Shipping Gateway files after Minimum Order Value
const gatewayHtml = 
                          <div class="mb-2">
                            <label class="zmxncvo" style="font-size: 0.85rem; margin-top:0;">Payment Gateway Files <span class="text-muted" style="font-weight:normal;">(Upload here all the document about payment gateway files)</span></label>
                            <input type="file" name="eco_payment_gateway_file" id="eco_payment_gateway_file" style="display: none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'eco_payment_gateway_text')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('eco_payment_gateway_file').click()">
                              <span id="eco_payment_gateway_text" class="upload-placeholder-text">Upload Payment Gateway Files</span>
                            </div>
                          </div>
                          
                          <div class="mb-2">
                            <label class="zmxncvo" style="font-size: 0.85rem; margin-top:0;">Shipping Gateway Files <span class="text-muted" style="font-weight:normal;">(Upload here all the document about shipping gateway application files)</span></label>
                            <input type="file" name="eco_shipping_gateway_file" id="eco_shipping_gateway_file" style="display: none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'eco_shipping_gateway_text')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('eco_shipping_gateway_file').click()">
                              <span id="eco_shipping_gateway_text" class="upload-placeholder-text">Upload Shipping Gateway Files</span>
                            </div>
                          </div>
;
content = content.replace(/(<input type="text" name="eco_coupon_min_val" class="kjhdsf" placeholder="e\.g\. \?999">\s*<\/div>)/, "\n" + gatewayHtml);


// 2. Add E-commerce Standard Legal Pages logic
const ecoLegalOld = <!-- Privacy Policy -->;
const ecoLegalNew = 
                        <div class="option-card-grid mb-3">
                          <label class="option-card">
                            <input type="radio" name="eco_legal_mode" value="I have a content" onchange="handleOptionCardChange(this); toggleEcoLegalMode(this.value)">
                            <i class="fas fa-file-alt"></i>
                            <span>I have a content</span>
                          </label>
                          <label class="option-card">
                            <input type="radio" name="eco_legal_mode" value="Help me to generate a content" onchange="handleOptionCardChange(this); toggleEcoLegalMode(this.value)">
                            <i class="fas fa-magic"></i>
                            <span>Help me to generate a content</span>
                          </label>
                        </div>
                        
                        <div id="ecoGenerateContentContainer" style="display: none;">
                          <textarea name="eco_generate_legal_desc" class="oiuwqer mt-2 mb-3" rows="3" placeholder="Tell us about your business, target audience, or any specific points you want included."></textarea>
                          <!-- Company Information Field -->
                          <div class="mb-3">
                            <label class="zmxncvo">Company information</label>
                            <input type="text" name="eco_company_info" class="kjhdsf" placeholder="Enter Company Name, Registration No. etc.">
                          </div>
                        </div>

                        <div id="ecoLegalOptionsList" style="display: none;">
                        <!-- Privacy Policy -->;

content = content.replace(ecoLegalOld, ecoLegalNew);

// Add Shipping and Refund policy to the list
const footerNoteOld = <!-- Footer note -->;
const additionalLegalOptions = 
                        <!-- Shipping Policy -->
                        <label class="std-legal-card" style="display:flex; align-items:flex-start; gap:14px; border:2px solid #e5e7eb; border-radius:12px; padding:16px 18px; margin-bottom:10px; cursor:pointer; background:#fafafa; transition:all 0.22s ease; position:relative; user-select:none;">
                          <span class="slc-box" style="width:20px; height:20px; border:2px solid #d1d5db; border-radius:5px; flex-shrink:0; margin-top:2px; display:flex; align-items:center; justify-content:center; transition:all 0.18s ease; background:#fff;">
                            <i class="fas fa-check" style="font-size:11px; color:#fff; display:none;"></i>
                          </span>
                          <input type="checkbox" name="eco_legal[]" value="Shipping Policy" class="slc-check" style="position:absolute; opacity:0; width:0; height:0;">
                          <div style="display:flex; gap:12px; align-items:flex-start; flex:1;">
                            <i class="fas fa-truck" style="font-size:16px; color:#053c7d; margin-top:2px; flex-shrink:0;"></i>
                            <div>
                              <div style="font-size:14px; font-weight:700; color:#053c7d; margin-bottom:3px;">Shipping Policy</div>
                              <div style="font-size:12px; color:#6b7280; line-height:1.5;">Defines shipping costs, methods, delivery times, and international shipping options.</div>
                            </div>
                          </div>
                        </label>

                        <!-- Refund Policy -->
                        <label class="std-legal-card" style="display:flex; align-items:flex-start; gap:14px; border:2px solid #e5e7eb; border-radius:12px; padding:16px 18px; margin-bottom:10px; cursor:pointer; background:#fafafa; transition:all 0.22s ease; position:relative; user-select:none;">
                          <span class="slc-box" style="width:20px; height:20px; border:2px solid #d1d5db; border-radius:5px; flex-shrink:0; margin-top:2px; display:flex; align-items:center; justify-content:center; transition:all 0.18s ease; background:#fff;">
                            <i class="fas fa-check" style="font-size:11px; color:#fff; display:none;"></i>
                          </span>
                          <input type="checkbox" name="eco_legal[]" value="Refund Policy" class="slc-check" style="position:absolute; opacity:0; width:0; height:0;">
                          <div style="display:flex; gap:12px; align-items:flex-start; flex:1;">
                            <i class="fas fa-undo" style="font-size:16px; color:#053c7d; margin-top:2px; flex-shrink:0;"></i>
                            <div>
                              <div style="font-size:14px; font-weight:700; color:#053c7d; margin-bottom:3px;">Refund Policy</div>
                              <div style="font-size:12px; color:#6b7280; line-height:1.5;">Details the conditions under which customers can return products and receive a refund.</div>
                            </div>
                          </div>
                        </label>
                        </div> <!-- End of ecoLegalOptionsList -->
                        <!-- Footer note -->;

content = content.replace(footerNoteOld, additionalLegalOptions);

// 3. Add toggleEcoLegalMode JS function
const jsTarget = // Card click handler for Radio / Checkbox inputs;
const toggleJs = 
function toggleEcoLegalMode(val) {
    if (val === 'I have a content') {
        #ecoLegalOptionsList.slideDown(200);
        #ecoGenerateContentContainer.slideUp(200);
    } else if (val === 'Help me to generate a content') {
        #ecoLegalOptionsList.slideUp(200);
        #ecoGenerateContentContainer.slideDown(200);
    } else {
        #ecoLegalOptionsList.slideUp(200);
        #ecoGenerateContentContainer.slideUp(200);
    }
}

// Card click handler for Radio / Checkbox inputs;
content = content.replace(jsTarget, toggleJs);


// 4. Uniform pill buttons for Free Shipping and Buy 1 Get 1
// We find Free shipping text and wrap it
content = content.replace(/<span style="font-size:13\.5px; font-weight:600; color:#333;">Free shipping<\/span>/g, '<div class="discount-pill">Free shipping</div>');
content = content.replace(/<span style="font-size:13\.5px; font-weight:600; color:#333;">Buy 1 get 1<\/span>/g, '<div class="discount-pill">Buy 1 get 1</div>');
// Add CSS for discount-pill if not there
if(!content.includes('.discount-pill')) {
    content = content.replace('</style>', 
    .discount-pill {
        display: inline-block;
        padding: 5px 10px;
        background: #f0f4ff;
        border: 1px solid #c2d5ff;
        border-radius: 20px;
        font-size: 13.5px;
        font-weight: 600;
        color: #053c7d;
        text-align: center;
        width: 100%;
        margin-top: 5px;
    }
    </style>);
}

fs.writeFileSync('requirements.php', content);
console.log('Fixed requirements.php!');
