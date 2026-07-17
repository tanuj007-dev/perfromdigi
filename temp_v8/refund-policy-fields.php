
<div id="ecoRefundPolicyPanel" class="mb-4" style="text-align: left;">

  <!-- Do you accept returns? -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 0; margin-bottom: 6px;">Do you accept returns? <span class="text-danger">*</span></label>
    <div class="pill-group mobile-pill-grid-layout" data-name="return_accept">
      <div class="pill-item" data-value="Yes, accept returns">Yes, accept returns</div>
      <div class="pill-item" data-value="No returns">No returns</div>
      <input type="hidden" name="eco_return_accept" value="">
    </div>
  </div>

  <div id="returnDetailsContainer" style="display: none;">

  <!-- Return window -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 6px;">Return window <span class="text-danger">*</span></label>
    <div class="pill-group mobile-pill-grid-layout has-odd-items" data-name="return_window">
      <div class="pill-item" data-value="7 days">7 days</div>
      <div class="pill-item" data-value="14 days">14 days</div>
      <div class="pill-item" data-value="30 days">30 days</div>
      <div class="pill-item" data-value="No returns">No returns</div>
      <div class="pill-item" data-value="Custom">Custom</div>
      <input type="hidden" name="eco_return_window" value="">
    </div>
    <div style="background: #fdfaf6; border-left: 3px solid #ff8500; padding: 10px 15px; font-size: 12.5px; color: #666; border-radius: 0 8px 8px 0; margin-top: 8px; display: flex; align-items: center; gap: 8px;">
      <i class="fas fa-info-circle" style="color: #ff8500; font-size: 14px;"></i>
      <span>Return window starts from the date of delivery.</span>
    </div>
  </div>

  <!-- Refund method -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 6px;">Refund method <span class="text-danger">*</span></label>
    <div class="charge-card-grid style-three-cols" class="charge-card-grid spec-three-cols">
      <div class="charge-card" data-value="Original payment">
        <div class="cc-title">Original payment</div>
        <div class="cc-desc">Back to card/UPI</div>
      </div>
      <div class="charge-card" data-value="Store credit">
        <div class="cc-title">Store credit</div>
        <div class="cc-desc">Wallet/coupon</div>
      </div>
      <div class="charge-card" data-value="Exchange only">
        <div class="cc-title">Exchange only</div>
        <div class="cc-desc">No money back</div>
      </div>
      <input type="hidden" name="eco_return_refund_method" value="">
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
