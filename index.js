
// Cursor
const cursor = document.getElementById("cursor");
const trail = document.getElementById("cursorTrail");
let mx = 0,
    my = 0,
    tx = 0,
    ty = 0;
document.addEventListener("mousemove", (e) => {
    mx = e.clientX;
    my = e.clientY;
    cursor.style.left = mx - 6 + "px";
    cursor.style.top = my - 6 + "px";
});
setInterval(() => {
    tx += (mx - tx) * 0.12;
    ty += (my - ty) * 0.12;
    trail.style.left = tx - 16 + "px";
    trail.style.top = ty - 16 + "px";
}, 16);
document.addEventListener(
    "mousedown",
    () => (cursor.style.transform = "scale(0.6)"),
);
document.addEventListener(
    "mouseup",
    () => (cursor.style.transform = "scale(1)"),
);

// Page navigation
function showPage(id) {
    document
        .querySelectorAll(".page")
        .forEach((p) => p.classList.remove("active"));
    document.getElementById(id).classList.add("active");
    window.scrollTo({ top: 0, behavior: "smooth" });
    document.getElementById("navLinks").classList.remove("open");
    setTimeout(initReveal, 100);
    if (id === "about") setTimeout(animateBars, 400);
    const scrollHint = document.querySelector(".scroll-hint");
    if (scrollHint) {
        if (id === "home") {
            scrollHint.classList.add("hide");
        } else {
            scrollHint.classList.remove("hide");
        }
    }
}

// Mobile nav
function toggleNav() {
    document.getElementById("navLinks").classList.toggle("open");
}

// Scroll reveal
function initReveal() {
    const els = document.querySelectorAll(".page.active .reveal");
    const obs = new IntersectionObserver(
        (entries) => {
            entries.forEach((e, i) => {
                if (e.isIntersecting) {
                    setTimeout(() => e.target.classList.add("visible"), i * 80);
                }
            });
        },
        { threshold: 0.1 },
    );
    els.forEach((el) => obs.observe(el));
}

// Skill bars
function animateBars() {
    document.querySelectorAll(".skill-bar-fill").forEach((bar) => {
        bar.style.width = bar.dataset.width + "%";
    });
}

// ── EmailJS Configuration ───────────────────────────────
const EMAILJS_PUBLIC_KEY = "rJo6P-nrAKoRXpZ2x";
const EMAILJS_SERVICE_ID = "service_vjstyjd";
const EMAILJS_TEMPLATE_ID = "template_zov0qed";

// Initialise EmailJS
emailjs.init(EMAILJS_PUBLIC_KEY);

// ── Form ─────────────────────────
async function submitForm(e) {
    e.preventDefault();

    const btn = document.getElementById("submitBtn");
    const successEl = document.getElementById("formSuccess");
    const errorEl = document.getElementById("formError");

    // Reset messages
    successEl.style.display = "none";
    errorEl.style.display = "none";

    // Grab values
    const firstName = document.getElementById("firstName").value.trim();
    const lastName = document.getElementById("lastName").value.trim();
    const email = document.getElementById("emailAddr").value.trim();
    const service = document.getElementById("service").value;
    const budget = document.getElementById("budget").value;
    const message = document.getElementById("message").value.trim();

    // Basic client-side validation
    if (!firstName || !lastName || !email || !message) {
        errorEl.textContent = "⚠ Please fill in all required fields.";
        errorEl.style.display = "block";
        return;
    }
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        errorEl.textContent = "⚠  Please enter a valid email address.";
        errorEl.style.display = "block";
        return;
    }

    // Loading state
    btn.disabled = true;
    btn.textContent = "Sending...";

    // Template parameters — must match {{variables}} in your EmailJS template
    const templateParams = {
        from_name: `${firstName} ${lastName}`,
        reply_to: email,
        service: service || "Not specified",
        budget: budget || "Not specified",
        message: message,
    };

    try {
        await emailjs.send(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, templateParams);

        successEl.textContent = "✓  Message sent! We'll be in touch within 24 hours.";
        successEl.style.display = "block";

        // Clear form
        ["firstName", "lastName", "emailAddr", "message"].forEach(id => {
            document.getElementById(id).value = "";
        });
        document.getElementById("service").selectedIndex = 0;
        document.getElementById("budget").selectedIndex = 0;

    } catch (err) {
        console.error("EmailJS error:", err);
        errorEl.textContent = "✗  Failed to send. Please email us directly at emmyyung245@gmail.com";
        errorEl.style.display = "block";
    } finally {
        btn.disabled = false;
        btn.textContent = "Send Message →";
    }
}

// Init
initReveal();

// Typing effect on home headline
const glitch = document.querySelector(".home-headline");
if (glitch) {
    setInterval(() => {
        glitch.style.textShadow = `${(Math.random() - 0.5) * 4}px 0 rgba(0,245,255,0.5)`;
        setTimeout(() => (glitch.style.textShadow = "none"), 80);
    }, 4000);
}

// Particle dots background
const canvas = document.createElement("canvas");
canvas.style.cssText =
    "position:fixed;inset:0;z-index:0;pointer-events:none;opacity:0.4;";
document.body.prepend(canvas);
const ctx = canvas.getContext("2d");
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;
window.addEventListener("resize", () => {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
});
const dots = Array.from({ length: 60 }, () => ({
    x: Math.random() * canvas.width,
    y: Math.random() * canvas.height,
    vx: (Math.random() - 0.5) * 0.3,
    vy: (Math.random() - 0.5) * 0.3,
    r: Math.random() * 1.5 + 0.5,
}));
function drawParticles() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    dots.forEach((d) => {
        d.x += d.vx;
        d.y += d.vy;
        if (d.x < 0 || d.x > canvas.width) d.vx *= -1;
        if (d.y < 0 || d.y > canvas.height) d.vy *= -1;
        ctx.beginPath();
        ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
        ctx.fillStyle = "rgba(0,245,255,0.4)";
        ctx.fill();
    });
    dots.forEach((a, i) =>
        dots.slice(i + 1).forEach((b) => {
            const dist = Math.hypot(a.x - b.x, a.y - b.y);
            if (dist < 120) {
                ctx.beginPath();
                ctx.moveTo(a.x, a.y);
                ctx.lineTo(b.x, b.y);
                ctx.strokeStyle = `rgba(0,245,255,${0.08 * (1 - dist / 120)})`;
                ctx.lineWidth = 0.5;
                ctx.stroke();
            }
        }),
    );
    requestAnimationFrame(drawParticles);
}
drawParticles();