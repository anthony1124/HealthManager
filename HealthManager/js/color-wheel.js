window.onload = function() {
    const canvas = document.getElementById('colorWheel');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    const radius = canvas.width / 2;
    const toRadians = Math.PI / 180;
    
    // Draw the color wheel
    for (let angle = 0; angle < 360; angle++) {
        const startAngle = angle * toRadians;
        const endAngle = (angle + 1) * toRadians;
        
        ctx.beginPath();
        ctx.moveTo(radius, radius);
        ctx.arc(radius, radius, radius, startAngle, endAngle);
        ctx.closePath();
        ctx.fillStyle = `hsl(${angle}, 100%, 50%)`;
        ctx.fill();
    }

    // Add click event listener to the canvas
    canvas.addEventListener('click', function(event) {
        const rect = canvas.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;
        const imageData = ctx.getImageData(x, y, 1, 1).data;
        const [r, g, b] = imageData;

        const hexColor = rgbToHex(r, g, b);
        document.getElementById('colorCode').value = hexColor;
        document.getElementById('colorDisplay').style.backgroundColor = hexColor;
    });

    // Convert RGB to HEX
    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = x.toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('');
    }
};
