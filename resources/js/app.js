import "./bootstrap";
import "preline";
// هذا كود بسيط لتجربة الوضع الليلي
// يمكنك استخدامه كزر تبديل للوضع
document.addEventListener("livewire:navigated", () => {
    window.HSStaticMethods.autoInit();
});
import Swal from "sweetalert2";

window.Swal = Swal;
