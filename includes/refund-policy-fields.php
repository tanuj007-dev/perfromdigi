<style>
  .two-col-grid-pill {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 10px !important;
    align-items: start !important;
  }
  .two-col-grid-pill .pill-option {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
  }
  .two-col-grid-pill .pill-item {
    height: auto !important;
    min-height: 52px !important;
    display: flex !important;
    align-items: center !important;
    padding: 10px 12px !important;
    box-sizing: border-box !important;
    white-space: normal !important;
    line-height: 1.4 !important;
    justify-content: flex-start !important;
    text-align: left !important;
    width: 100%;
    border-radius: 12px !important;
  }
  .two-col-grid-pill .pill-detail-field {
    width: 100%;
  }
  .two-col-grid-pill .pill-detail-input {
    width: 100% !important;
    height: 38px !important;
    font-size: 13px !important;
    border-radius: 10px !important;
    padding: 6px 12px !important;
    border-color: #ff8500 !important;
  }
  .return-window-detail,
  .refund-method-detail {
    display: none;
    margin-top: 12px;
  }
</style>
<div id="ecoRefundPolicyPanel" style="text-align: left; background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #e5e7eb; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">

  <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; border-bottom: 1px solid #f0f0f0; padding-bottom: 15px;">
    <div style="display: flex; align-items: center; gap: 10px;">
      <i class="fas fa-undo" style="color: #ff8500; font-size: 18px;"></i>
      <h4 style="margin: 0; font-size: 16px; font-weight: 700; color: #053c7d;">Refund & return policy</h4>
    </div>
    <span style="background: rgba(255,133,0,0.1); color: #ff8500; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px;">returns setup</span>
  </div>

  <!-- Do you accept returns? -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 0; margin-bottom: 6px;">Do you accept returns? <span class="text-danger">*</span></label>
    <div class="pill-group mobile-pill-grid-layout" data-name="return_accept">
      <div class="pill-item" data-value="Yes, accept returns">Yes, accept returns</div>
      <div class="pill-item" data-value="No returns">No returns</div>
      <div class="pill-item" data-value="Only exchange">Only exchange</div>
      <div class="pill-item" data-value="Case by case">Case by case</div>
      <input type="hidden" name="eco_return_accept" value="">
    </div>
  </div>

  <div id="returnDetailsContainer">

  <!-- Return window -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 6px;">Return window <span class="text-danger">*</span></label>
    <div class="pill-group mobile-pill-grid-layout has-odd-items" data-name="return_window">
      <div class="pill-item" data-value="7 days">7 days</div>
      <div class="pill-item" data-value="14 days">14 days</div>
      <div class="pill-item" data-value="30 days">30 days</div>
      <div class="pill-item" data-value="No returns">No returns</div>
      <div class="pill-item" data-value="Custom" data-needs-detail="1">Custom</div>
      <input type="hidden" name="eco_return_window" value="">
    </div>
    <div id="eco_return_window_detail" class="return-window-detail">
      <input type="text" name="eco_return_window_custom" class="kjhdsf pill-detail-input" placeholder="Enter custom return window (e.g. 10 days / until trial ends)" style="height: 38px; font-size: 13px; border-radius: 10px; padding: 6px 12px; border-color: #ff8500 !important;">
    </div>
    <div style="background: #fdfaf6; border-left: 3px solid #ff8500; padding: 10px 15px; font-size: 12.5px; color: #666; border-radius: 0 8px 8px 0; margin-top: 8px; display: flex; align-items: center; gap: 8px;">
      <i class="fas fa-info-circle" style="color: #ff8500; font-size: 14px;"></i>
      <span>Return window starts from the date of delivery.</span>
    </div>
  </div>

  <!-- Refund method -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 6px;">Refund method <span class="text-danger">*</span></label>
    <div class="charge-card-grid spec-three-cols" data-refund-method="1">
      <div class="charge-card" data-value="Original payment" data-needs-detail="1">
        <div class="cc-title">Original payment</div>
        <div class="cc-desc">Back to card/UPI</div>
        <div class="cc-detail-field" style="display: none; margin-top: 10px;" onclick="event.stopPropagation();">
          <input type="text" name="eco_return_refund_original_detail" class="kjhdsf charge-detail-input" placeholder="e.g. Refund in 5-7 days to original method" style="height: 38px; font-size: 13px; border-radius: 10px; padding: 6px 12px;">
        </div>
      </div>
      <div class="charge-card" data-value="Store credit" data-needs-detail="1">
        <div class="cc-title">Store credit</div>
        <div class="cc-desc">Wallet/coupon</div>
        <div class="cc-detail-field" style="display: none; margin-top: 10px;" onclick="event.stopPropagation();">
          <input type="text" name="eco_return_refund_credit_detail" class="kjhdsf charge-detail-input" placeholder="e.g. Store credit valid for 90 days" style="height: 38px; font-size: 13px; border-radius: 10px; padding: 6px 12px;">
        </div>
      </div>
      <div class="charge-card" data-value="Exchange only" data-needs-detail="0">
        <div class="cc-title">Exchange only</div>
        <div class="cc-desc">No money back</div>
      </div>
      <input type="hidden" name="eco_return_refund_method" value="">
      <input type="hidden" name="eco_return_refund_method_details" value="">
    </div>
  </div>

  <!-- Return conditions -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 6px;">Return conditions (select all that apply)</label>
    <div class="pill-group multi-select two-col-grid-pill" data-name="return_conditions" data-detail-flow="1">
      <div class="pill-option" data-value="Item unused" data-needs-detail="1">
        <div class="pill-item">Item unused</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_cond_detail_unused" placeholder="Add details for unused item rule">
        </div>
      </div>
      <div class="pill-option" data-value="Original packaging" data-needs-detail="1">
        <div class="pill-item">Original packaging</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_cond_detail_packaging" placeholder="Add packaging condition details">
        </div>
      </div>
      <div class="pill-option" data-value="With invoice" data-needs-detail="1">
        <div class="pill-item">With invoice</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_cond_detail_invoice" placeholder="Add invoice requirement details">
        </div>
      </div>
      <div class="pill-option" data-value="Tags intact" data-needs-detail="1">
        <div class="pill-item">Tags intact</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_cond_detail_tags" placeholder="Add tags requirement details">
        </div>
      </div>
      <div class="pill-option" data-value="Photo proof required" data-needs-detail="1">
        <div class="pill-item">Photo proof required</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_cond_detail_photo" placeholder="What photo proof is needed?">
        </div>
      </div>
      <div class="pill-option" data-value="Damaged items only" data-needs-detail="1">
        <div class="pill-item">Damaged items only</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_cond_detail_damaged" placeholder="Add damaged-item return details">
        </div>
      </div>
      <div class="pill-option" data-value="Wrong item received" data-needs-detail="1">
        <div class="pill-item">Wrong item received</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_cond_detail_wrong" placeholder="Add wrong-item return details">
        </div>
      </div>
      <input type="hidden" name="eco_return_conditions" value="">
      <input type="hidden" name="eco_return_conditions_details" value="">
    </div>
  </div>

  <!-- Non-returnable items -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 6px;">Non-returnable items (if any)</label>
    <div class="pill-group multi-select two-col-grid-pill" data-name="return_non_returnable" data-detail-flow="1" data-none-value="None">
      <div class="pill-option" data-value="Undergarments" data-needs-detail="1">
        <div class="pill-item">Undergarments</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_nr_undergarments" placeholder="Add undergarments policy note">
        </div>
      </div>
      <div class="pill-option" data-value="Perishables" data-needs-detail="1">
        <div class="pill-item">Perishables</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_nr_perishables" placeholder="Add perishables policy note">
        </div>
      </div>
      <div class="pill-option" data-value="Custom/personalized" data-needs-detail="1">
        <div class="pill-item">Custom/personalized</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_nr_custom" placeholder="Add custom/personalized policy note">
        </div>
      </div>
      <div class="pill-option" data-value="Digital products" data-needs-detail="1">
        <div class="pill-item">Digital products</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_nr_digital" placeholder="Add digital products policy note">
        </div>
      </div>
      <div class="pill-option" data-value="Sale items" data-needs-detail="1">
        <div class="pill-item">Sale items</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_nr_sale" placeholder="Add sale items policy note">
        </div>
      </div>
      <div class="pill-option" data-value="Product has been used or worn" data-needs-detail="1">
        <div class="pill-item">Product has been used or worn</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_nr_used" placeholder="Add used/worn product note">
        </div>
      </div>
      <div class="pill-option" data-value="Product is damaged by the customer" data-needs-detail="1">
        <div class="pill-item">Product is damaged by the customer</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_nr_customer_damage" placeholder="Add customer-damage policy note">
        </div>
      </div>
      <div class="pill-option" data-value="Original tags are missing" data-needs-detail="1">
        <div class="pill-item">Original tags are missing</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_nr_missing_tags" placeholder="Add missing tags policy note">
        </div>
      </div>
      <div class="pill-option" data-value="Missing invoice or proof of purchase" data-needs-detail="1">
        <div class="pill-item">Missing invoice or proof of purchase</div>
        <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
          <input type="text" class="kjhdsf pill-detail-input" name="eco_return_nr_missing_invoice" placeholder="Add missing invoice policy note">
        </div>
      </div>
      <div class="pill-option" data-value="None" data-needs-detail="0">
        <div class="pill-item">None</div>
      </div>
      <input type="hidden" name="eco_return_non_returnable" value="">
      <input type="hidden" name="eco_return_non_returnable_details" value="">
    </div>
  </div>

  <!-- Who pays return shipping? -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 6px;">Who pays return shipping? <span class="text-danger">*</span></label>
    <div class="pill-group mobile-pill-grid-layout has-odd-items" data-name="return_shipping_payer">
      <div class="pill-item" data-value="Customer pays">Customer pays</div>
      <div class="pill-item" data-value="We arrange pickup">We arrange pickup</div>
      <div class="pill-item" data-value="Depends on reason">Depends on reason</div>
      <input type="hidden" name="eco_return_shipping_payer" value="">
    </div>
  </div>

  <!-- Refund processing time -->
  <div class="mb-2">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 6px;">Refund processing time</label>
    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
      <div style="display: flex; align-items: center; gap: 8px;">
        <input type="number" name="eco_return_proc_min" class="kjhdsf" style="width: 80px !important; text-align: center; height: 38px; padding: 5px 10px; border-radius: 8px; border: 1px solid #ccc;" placeholder="Min" value="5">
        <span style="font-size: 13px; color: #777;">-</span>
        <input type="number" name="eco_return_proc_max" class="kjhdsf" style="width: 80px !important; text-align: center; height: 38px; padding: 5px 10px; border-radius: 8px; border: 1px solid #ccc;" placeholder="Max" value="7">
      </div>
      <span style="font-size: 13.5px; color: #555; font-weight: 500;">business days after return received</span>
    </div>
  </div>
  </div>
</div>

<script>
  function toggleReturnDetails() {
    const acceptReturnInput = document.querySelector('input[name="eco_return_accept"]');
    const returnDetailsContainer = document.getElementById('returnDetailsContainer');
    
    if (acceptReturnInput && returnDetailsContainer) {
      if (acceptReturnInput.value === 'Yes, accept returns') {
        returnDetailsContainer.style.display = 'block';
      } else {
        returnDetailsContainer.style.display = 'none';
      }
    }
  }

  document.addEventListener('click', function(e) {
    if (e.target.closest('.pill-group[data-name="return_accept"]')) {
      setTimeout(toggleReturnDetails, 50);
    }
  });

  setTimeout(toggleReturnDetails, 500);
</script>
