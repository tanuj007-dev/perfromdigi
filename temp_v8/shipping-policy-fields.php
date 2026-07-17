
<div id="ecoShippingPolicyPanel" class="mb-4" style="text-align: left;">

  <!-- Where do you ship? -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 0; margin-bottom: 6px;">Where do you ship? <span class="text-danger">*</span></label>
    <div class="pill-group mobile-pill-grid-layout" data-name="shipping_where">
      <div class="pill-item" data-value="India only">India only</div>
      <div class="pill-item" data-value="International">International</div>
      <div class="pill-item" data-value="Both">Both</div>
      <div class="pill-item" data-value="Selected states only">Selected states only</div>
      <input type="hidden" name="eco_ship_where" value="">
    </div>
  </div>

  <!-- Shipping charges type -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 6px;">Shipping charges type <span class="text-danger">*</span></label>
    <div class="charge-card-grid">
      <div class="charge-card" data-value="Free shipping">
        <div class="cc-title">Free shipping</div>
        <div class="cc-desc">Always free</div>
      </div>
      <div class="charge-card" data-value="Flat rate">
        <div class="cc-title">Flat rate</div>
        <div class="cc-desc">Fixed amount</div>
      </div>
      <div class="charge-card" data-value="Free above X">
        <div class="cc-title">Free above ₹X</div>
        <div class="cc-desc">Cart value based</div>
      </div>
      <div class="charge-card" data-value="Weight based">
        <div class="cc-title">Weight based</div>
        <div class="cc-desc">Per kg charge</div>
      </div>
      <div class="charge-card" data-value="COD available">
        <div class="cc-title">COD available</div>
        <div class="cc-desc">+ extra COD fee</div>
      </div>
      <div class="charge-card" data-value="Custom">
        <div class="cc-title">Custom</div>
        <div class="cc-desc">I'll explain below</div>
      </div>
      <input type="hidden" name="eco_ship_charge_type" value="">
    </div>
  </div>

  <!-- Expected delivery time -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 10px;">Expected delivery time <span class="text-danger">*</span></label>
    <div style="display: flex; flex-direction: column; gap: 12px;">
      <div class="delivery-time-row" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <span style="font-size: 13.5px; color: #444; min-width: 130px; font-weight: 500;">Domestic (India):</span>
        <div style="display: flex; align-items: center; gap: 8px;">
          <input type="number" name="eco_ship_time_dom_min" class="kjhdsf" style="width: 80px !important; text-align: center; height: 38px; padding: 5px 10px; border-radius: 8px; border: 1px solid #ccc;" placeholder="Min" value="3">
          <span style="font-size: 13px; color: #777;">-</span>
          <input type="number" name="eco_ship_time_dom_max" class="kjhdsf" style="width: 80px !important; text-align: center; height: 38px; padding: 5px 10px; border-radius: 8px; border: 1px solid #ccc;" placeholder="Max" value="7">
        </div>
        <span style="font-size: 13.5px; color: #555; font-weight: 500;">business days</span>
      </div>
      <div class="delivery-time-row" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <span style="font-size: 13.5px; color: #444; min-width: 130px; font-weight: 500;">International (If applicable):</span>
        <div style="display: flex; align-items: center; gap: 8px;">
          <input type="number" name="eco_ship_time_int_min" class="kjhdsf" style="width: 80px !important; text-align: center; height: 38px; padding: 5px 10px; border-radius: 8px; border: 1px solid #ccc;" placeholder="Min" value="10">
          <span style="font-size: 13px; color: #777;">-</span>
          <input type="number" name="eco_ship_time_int_max" class="kjhdsf" style="width: 80px !important; text-align: center; height: 38px; padding: 5px 10px; border-radius: 8px; border: 1px solid #ccc;" placeholder="Max" value="21">
        </div>
        <span style="font-size: 13.5px; color: #555; font-weight: 500;">days</span>
      </div>
    </div>
  </div>

  <!-- Shipping features -->
  <div class="mb-3">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 6px;">Shipping features</label>
    <div style="display: flex; flex-direction: column; gap: 12px; background: #fff; padding: 16px 20px; border-radius: 12px; border: 1px solid #eee; box-shadow: 0 2px 6px rgba(0,0,0,0.02);">
      
      <!-- Feature 1: Order tracking -->
      <div style="display: flex; align-items: center; justify-content: space-between; gap: 15px;">
        <div>
          <div style="font-size: 13.5px; font-weight: 600; color: #333; display: flex; align-items: center; gap: 6px;"><i class="fas fa-search-location" style="color: #053c7d;"></i> Order tracking link</div>
          <div style="font-size: 11.5px; color: #777;">Customer gets tracking after dispatch</div>
        </div>
        <label class="pdm-switch">
          <input type="checkbox" name="eco_ship_feature_tracking" value="Enabled">
          <span class="pdm-slider"></span>
        </label>
      </div>
      
      <!-- Feature 2: COD -->
      <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #f5f5f5; padding-top: 10px; gap: 15px;">
        <div>
          <div style="font-size: 13.5px; font-weight: 600; color: #333; display: flex; align-items: center; gap: 6px;"><i class="fas fa-money-bill-wave" style="color: #053c7d;"></i> COD (Cash on Delivery)</div>
          <div style="font-size: 11.5px; color: #777;">Allow cash payment on delivery</div>
        </div>
        <label class="pdm-switch">
          <input type="checkbox" name="eco_ship_feature_cod" value="Enabled">
          <span class="pdm-slider"></span>
        </label>
      </div>
      
      <!-- Feature 3: Same-day delivery -->
      <div style="display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #f5f5f5; padding-top: 10px; gap: 15px;">
        <div>
          <div style="font-size: 13.5px; font-weight: 600; color: #333; display: flex; align-items: center; gap: 6px;"><i class="fas fa-shipping-fast" style="color: #053c7d;"></i> Same-day / express delivery</div>
          <div style="font-size: 11.5px; color: #777;">Fast delivery option at extra cost</div>
        </div>
        <label class="pdm-switch">
          <input type="checkbox" name="eco_ship_feature_express" value="Enabled">
          <span class="pdm-slider"></span>
        </label>
      </div>
    </div>
  </div>

  <div class="mb-2">
    <label class="zmxncvo" style="font-size: 0.95rem; margin-top: 14px; margin-bottom: 6px;">Additional shipping notes</label>
    <textarea name="eco_ship_notes" class="oiuwqer" rows="2" placeholder="e.g. No delivery on Sundays, remote areas may take extra 2-3 days..."></textarea>
  </div>
</div>
