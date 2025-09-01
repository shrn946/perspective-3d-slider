function createSlider3d() {
	const _ = el => document.querySelector(el);
	const slider = _(".slider3d");
	if (!slider) return; // no slider on page

	const left = _(".slider3d_left");
	const right = _(".slider3d_right");
	const wrap = slider.querySelector(".slider3d_wrap");
	const all = wrap.children.length;

	if (all === 0) return;

	const gCS = window.getComputedStyle(slider);
	const width = parseInt(gCS.width);
	const myR = width / (2 * Math.tan(Math.PI / all));
	const step = 360 / all;
	let angle = 0;

	// position slides around the circle
	for (let i = 0; i < all; i++) {
		const rad = i * step * Math.PI / 180;
		wrap.children[i].style.transform = `
			translate3d(${myR * Math.sin(rad)}px,0,${myR * Math.cos(rad)}px)
			rotateY(${i * step}deg)
		`;
	}

	function nav(d) {
		angle += step * d;
		wrap.style.transform = `
			translateZ(${-myR}px)
			rotateY(${angle}deg)
		`;
	}

	if (left) left.onclick = () => nav(1);
	if (right) right.onclick = () => nav(-1);

	/* ---------- Drag Support ---------- */
	let isDragging = false;
	let startX = 0;

	function onDragStart(e) {
		isDragging = true;
		startX = e.type.includes("mouse") ? e.clientX : e.touches[0].clientX;
	}

	function onDragMove(e) {
		if (!isDragging) return;
		const x = e.type.includes("mouse") ? e.clientX : e.touches[0].clientX;
		const delta = x - startX;
		angle += delta * 0.3; // sensitivity
		wrap.style.transform = `
			translateZ(${-myR}px)
			rotateY(${angle}deg)
		`;
		startX = x;
	}

	function onDragEnd() {
		isDragging = false;
	}

	slider.addEventListener("mousedown", onDragStart);
	window.addEventListener("mousemove", onDragMove);
	window.addEventListener("mouseup", onDragEnd);

	slider.addEventListener("touchstart", onDragStart, { passive: true });
	window.addEventListener("touchmove", onDragMove, { passive: true });
	window.addEventListener("touchend", onDragEnd);

	/* ---------- End Drag Support ---------- */

	nav(0);
}

window.addEventListener("resize", createSlider3d);
window.addEventListener("load", createSlider3d);

/* ---------------- Respect WP Options ---------------- */
(() => {
	const slider = document.querySelector(".slider3d");
	const wrap = slider ? slider.querySelector(".slider3d_wrap") : null;
	if (!slider || !wrap) return;

	// Get settings from root container classes (added by PHP shortcode)
	const root = document.querySelector(".wp3dslider-root");

	// Backface visibility
	if (root && root.classList.contains("wp3d-show-backface")) {
		for (let child of wrap.children) {
			child.style.backfaceVisibility = "visible";
		}
	} else {
		for (let child of wrap.children) {
			child.style.backfaceVisibility = "hidden";
		}
	}

	// Overflow
	if (root && root.classList.contains("wp3d-allow-overflow")) {
		slider.style.overflow = "visible";
	} else {
		slider.style.overflow = "hidden";
	}
})();
