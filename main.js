document.addEventListener("DOMContentLoaded", function () {
  var flash = document.getElementById("flash");
  if (flash) {
    setTimeout(function () {
      flash.classList.add("fade");
      setTimeout(function () { flash.remove(); }, 400);
    }, 3200);
  }

  var card = document.querySelector('input[name="card_number"]');
  if (card) {
    card.addEventListener("input", function () {
      var digits = card.value.replace(/\D/g, "").slice(0, 19);
      card.value = digits.replace(/(\d{4})(?=\d)/g, "$1 ");
    });
  }

  var expiry = document.querySelector('input[name="expiry"]');
  if (expiry) {
    expiry.addEventListener("input", function () {
      var digits = expiry.value.replace(/\D/g, "").slice(0, 4);
      expiry.value = digits.length > 2 ? digits.slice(0, 2) + "/" + digits.slice(2) : digits;
    });
  }

  var cvc = document.querySelector('input[name="cvc"]');
  if (cvc) {
    cvc.addEventListener("input", function () {
      cvc.value = cvc.value.replace(/\D/g, "").slice(0, 4);
    });
  }
});
