import.meta.glob(["../images/**", "../fonts/**"]);
import alpine from "alpinejs";
import '@tailwindplus/elements';

Object.assign(window, { Alpine: alpine }).Alpine.start();
