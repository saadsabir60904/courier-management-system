// ─── admin.js — Admin Portal JS ──────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
  // ── Courier form: auto-update agent dropdown label ─────────────────────────
  const agentSelect = document.getElementById('agent_id');
  if (agentSelect) {
    agentSelect.addEventListener('change', () => {
      const selected = agentSelect.options[agentSelect.selectedIndex];
      const citySpan = document.getElementById('agentCityPreview');
      if (citySpan) citySpan.textContent = selected.dataset.city || '—';
    });
  }

  // ── SMS form: auto-fill phone numbers based on selected courier ────────────
  const courierSelect = document.getElementById('courier_id');
  const senderPhone   = document.getElementById('sender_phone_display');
  const receiverPhone = document.getElementById('receiver_phone_display');
  const msgArea       = document.getElementById('sms_message');
  const msgTemplate   = document.getElementById('msgTemplate');

  if (courierSelect) {
    courierSelect.addEventListener('change', () => {
      const opt = courierSelect.options[courierSelect.selectedIndex];
      if (senderPhone)   senderPhone.textContent   = opt.dataset.senderPhone   || '—';
      if (receiverPhone) receiverPhone.textContent = opt.dataset.receiverPhone || '—';
      if (msgArea && msgTemplate) updateTemplate(opt);
    });
    // Fire on load if there's a pre-selected value
    if (courierSelect.value) courierSelect.dispatchEvent(new Event('change'));
  }

  function updateTemplate(opt) {
    const conno   = opt.dataset.consignment  || '';
    const sender  = opt.dataset.senderName   || '';
    const receiver= opt.dataset.receiverName || '';
    const from    = opt.dataset.senderCity   || '';
    const to      = opt.dataset.receiverCity || '';
    const status  = opt.dataset.status        || '';
    const date    = opt.dataset.delivery      || '';
    const type    = msgTemplate ? msgTemplate.value : 'from_to';

    if (type === 'delivery') {
      msgArea.value = `Dear ${receiver}, your parcel ${conno} from ${from} has been DELIVERED successfully. Thank you for choosing CMS Logistics!`;
    } else {
      msgArea.value = `Dear ${sender} & ${receiver}, your courier ${conno} (${from} → ${to}) is now ${status.replace(/_/g,' ')}. Expected delivery: ${date}. — CMS Logistics`;
    }
  }

  if (msgTemplate) {
    msgTemplate.addEventListener('change', () => {
      const opt = courierSelect.options[courierSelect.selectedIndex];
      if (opt && opt.value) updateTemplate(opt);
    });
  }

  // ── Charges calculator ─────────────────────────────────────────────────────
  const weightInput   = document.getElementById('weight');
  const chargesInput  = document.getElementById('charges');
  const courierType   = document.getElementById('courier_type');

  function recalcCharges() {
    if (!weightInput || !chargesInput || !chargesInput.dataset.auto) return;
    const w = parseFloat(weightInput.value) || 0;
    const rates = { standard: 120, express: 200, fragile: 280, document: 80 };
    const type  = (courierType ? courierType.value : 'standard') || 'standard';
    chargesInput.value = (w * (rates[type] || 120)).toFixed(2);
  }

  weightInput  && weightInput.addEventListener('input', recalcCharges);
  courierType  && courierType.addEventListener('change', recalcCharges);
});
