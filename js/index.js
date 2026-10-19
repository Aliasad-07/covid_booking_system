// JS for Mobile Menu Toggle (FIXED: Ab sirf yeh ek baar hai)
const btn = document.getElementById("menu-btn");
const menu = document.getElementById("menu");
btn.addEventListener("click", () => {
    // Toggle the hidden class to show/hide the menu
    menu.classList.toggle("hidden");
    // Optionally, change the icon from bars to close (or vice versa)
    const icon = btn.querySelector('i');
    if (menu.classList.contains('hidden')) {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
    } else {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
    }
});


  // Ye function har container ke liye alag se Three.js scene initialize karega
  function initThreeJS(containerId, color, spikeColor) {
   const container = document.getElementById(containerId);
   if (!container) return;

   // Container ki width aur height lein
   const width = container.clientWidth;
   const height = container.clientHeight;

   // Scene, Camera, Renderer
   const scene = new THREE.Scene();
   const camera = new THREE.PerspectiveCamera(50, width / height, 0.1, 1000);
   
   const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
   renderer.setSize(width, height);
   container.appendChild(renderer.domElement);

   // Resize handler (Agar window resize ho toh 3D element ki position theek rahe)
   window.addEventListener('resize', () => {
       const newWidth = container.clientWidth;
       const newHeight = container.clientHeight;
       renderer.setSize(newWidth, newHeight);
       camera.aspect = newWidth / newHeight;
       camera.updateProjectionMatrix();
   });

   // ---------------------------------------------
   // --- 3D COVID Virus Model Creation (UPDATE) ---
   // ---------------------------------------------
   
   // 1. Core Sphere (Virus Body)
   // Icosahedron (sphere with flat shading) ko chota kiya hai
   const coreGeometry = new THREE.IcosahedronGeometry(1.0, 1); 
   const coreMaterial = new THREE.MeshPhongMaterial({
       color: color,
       wireframe: false,
       shininess: 30,
       flatShading: true 
   });
   const virusCore = new THREE.Mesh(coreGeometry, coreMaterial);

   // 2. Spikes (L-shaped Cylinders for S-Protein look)
   const spikeCount = 30; // Spikes ki tadaad
   // Cylinder geometry: radiusTop, radiusBottom, height, radialSegments
   const spikeGeometry = new THREE.CylinderGeometry(0.05, 0.0, 0.7, 8); 
   const spikeMaterial = new THREE.MeshPhongMaterial({
       color: spikeColor, // Thora alag color spikes ke liye
       shininess: 100
   });

   // Spikes ko Group mein add karein taake woh core ke saath ghoomein
   const virusGroup = new THREE.Group();
   virusGroup.add(virusCore);

   // Randomly spikes ko core par place karna
   for (let i = 0; i < spikeCount; i++) {
       const spike = new THREE.Mesh(spikeGeometry, spikeMaterial);

       // Random coordinates (X, Y, Z) for position on a sphere
       let x = Math.random() * 2 - 1; // -1 to 1
       let y = Math.random() * 2 - 1;
       let z = Math.random() * 2 - 1;
       
       // Vector ki length ko normalize karke sphere surface par laana, aur thora sa distance (1.05) bahar nikalna
       const position = new THREE.Vector3(x, y, z).normalize().multiplyScalar(1.05);
       spike.position.copy(position);

       // Spike ko core se bahar ki taraf point karwana (face away from center)
       spike.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), position.normalize());
       
       // Thora aur adjust kiya taake woh bahar nikalta hua lage
       spike.translateY(0.35); // Spike ki height ka half

       virusGroup.add(spike);
   }

   scene.add(virusGroup);

   // Lights
   const light1 = new THREE.PointLight(0xffffff, 0.7, 100);
   light1.position.set(5, 5, 5);
   scene.add(light1);
   
   const light2 = new THREE.PointLight(0x10b981, 1, 100); // cc-green light for effect
   light2.position.set(-5, -5, -5);
   scene.add(light2);

   // Camera position (element thora door rakha taake frame mein poora fit ho)
   camera.position.z = 5;

   // Animation Loop
   function animate() {
       requestAnimationFrame(animate);
       
       // Poore virus group ko rotate karein
       virusGroup.rotation.x += 0.005; // Slow X rotation
       virusGroup.rotation.y += 0.01; // Standard Y rotation
       
       renderer.render(scene, camera);
   }

   animate();
}

// FIX: Three.js ko sirf large screens par initialize karein taake mobile par horizontal scroll issue resolve ho
if (window.innerWidth >= 768) { 
   // Dono (2) elements ko initialize karein, ab spikes ke color ke saath
   // Left: Green Virus (Color: Green, Spike Color: White/Light Grey)
   initThreeJS('threejs-container-left', 0x10b981, 0xffffff); 

   // Right: Blue Virus (Color: Blue, Spike Color: Red/Orange-ish)
   initThreeJS('threejs-container-right', 0x3b82f6, 0xffa07a); // Light Salmon for an orange spike effect
}


// --- Global Mouse Trail Particle Effect --- (Original code ka hissa)
const trailCanvas = document.getElementById('mouse-trail-canvas');
if (trailCanvas) {
    const ctx = trailCanvas.getContext('2d');
    let particles = [];
    const maxParticles = 50;

    // Resize canvas function
    function resizeCanvas() {
        trailCanvas.width = window.innerWidth;
        trailCanvas.height = window.innerHeight;
    }

    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    // Mouse listener
    window.addEventListener('mousemove', (event) => {
        for (let i = 0; i < 2; i++) { // Increase particle density slightly
            particles.push(new Particle(event.clientX, event.clientY));
        }
        if (particles.length > maxParticles) {
            particles.splice(0, particles.length - maxParticles);
        }
    });

    // Particle Class (Simple particle with fade)
    class Particle {
        constructor(x, y) {
            this.x = x;
            this.y = y;
            this.size = Math.random() * 2 + 1; // Smaller size for subtlety
            this.opacity = 0.8;
            this.vx = Math.random() * 2 - 1; // Random velocity
            this.vy = Math.random() * 2 - 1;
            this.friction = 0.95;
            this.color = '#10b981'; // cc-green
        }

        update() {
            this.x += this.vx;
            this.y += this.vy;
            this.vx *= this.friction;
            this.vy *= this.friction;
            this.size -= 0.05;
            this.opacity -= 0.015;
        }

        draw() {
            ctx.fillStyle = `rgba(16, 185, 129, ${this.opacity})`; // cc-green with fading opacity
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    // Animation Loop
    function handleParticles() {
        for (let i = 0; i < particles.length; i++) {
            particles[i].update();
            particles[i].draw();

            // Remove faded and shrunk particles
            if (particles[i].opacity < 0.05 || particles[i].size < 0.2) {
                particles.splice(i, 1);
                i--;
            }
        }
    }

    function animateTrail() {
        // Clear the canvas slightly to create a trail effect (instead of full clear)
        ctx.fillStyle = 'rgba(13, 17, 23, 0.05)'; // cc-dark (body background) ke shade mein slight transparency
        ctx.fillRect(0, 0, trailCanvas.width, trailCanvas.height);
        
        handleParticles();
        requestAnimationFrame(animateTrail);
    }
    
    animateTrail();
}
// --- End Global Mouse Trail Particle Effect ---


AOS.init({
   offset: 100, // Trigger point ko thora oopar kar diya
   duration: 800,
   easing: 'ease-in-out',
   once: true, // Animation sirf ek baar chale
});

document.addEventListener('DOMContentLoaded', () => {
// Aos library se conflict se bachne ke liye ya viewport mai aane par counter start karne ke liye Intersection Observer use kiya jaata hai.
const counterObserver = new IntersectionObserver((entries, observer) => {
   entries.forEach(entry => {
       if (entry.isIntersecting) {
           const counterElement = entry.target;
           const target = +counterElement.getAttribute('data-target');
           const prefix = counterElement.getAttribute('data-prefix') || '';
           const suffix = counterElement.getAttribute('data-suffix') || '';
           const valueDisplay = counterElement.querySelector('.counter-value');
           
           // Duration aur step size calculate karein (aap ise adjust kar sakte hain)
           const duration = 2000; // 2 seconds
           const startTimestamp = performance.now();
           
           const step = (timestamp) => {
               const elapsed = timestamp - startTimestamp;
               const progress = Math.min(elapsed / duration, 1);
               const currentValue = Math.floor(progress * target);
               
               valueDisplay.textContent = `${prefix}${currentValue.toLocaleString()}${suffix}`;

               if (progress < 1) {
                   window.requestAnimationFrame(step);
               } else {
                   // Jab ginti poori ho jaye to final target value set karein
                   valueDisplay.textContent = `${prefix}${target.toLocaleString()}${suffix}`;
                   observer.unobserve(counterElement); // Stop observing after counting
               }
           };

           window.requestAnimationFrame(step);
       }
   });
}, {
   threshold: 0.5 // Jab element ka 50% hissa screen par ho
});

// Sabhi counter elements ko dhundhein
const counterContainers = document.querySelectorAll('.glass-card[data-target]');

// Har container ko observer mein add karein
counterContainers.forEach(container => {
   counterObserver.observe(container);
});
});