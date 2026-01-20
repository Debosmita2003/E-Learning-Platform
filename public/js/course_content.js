
//For Certificate

// var canvas = document.getElementById("canvas"),
// ctx = canvas.getContext("2d"),
// image = document.getElementById("art");

// ctx.drawImage(image, 0, 0, canvas.width, canvas.height);

// function step() {
//   ctx.drawImage(image,0,0,80,80);
//   window.requestAnimationFrame(step);
// }

// window.requestAnimationFrame(step);


document.getElementById('download').addEventListener('click', async () => {
  const { jsPDF } = window.jspdf;
  const certificateElement = document.getElementById('certificate');

  // Temporarily scale certificate to match desired PDF size
  certificateElement.style.transform = "scale(2)";
  certificateElement.style.transformOrigin = "top left";

  // Delay a bit for scaling to apply
  await new Promise(resolve => setTimeout(resolve, 300));

  html2canvas(certificateElement, {
    scale: 2,
    useCORS: true, // allow external image rendering
    backgroundColor: null
  }).then(canvas => {
    const imgData = canvas.toDataURL('image/jpeg', 1.0);
    const pdf = new jsPDF('landscape', 'pt', [1500, 1500]);
    pdf.addImage(imgData, 'JPEG', 0, 0, 1500, 1500);
    pdf.save('certificate.pdf');

    // Reset scale
    certificateElement.style.transform = "scale(1)";
  }).catch(error => {
    console.error("Error capturing certificate:", error);
    alert("Failed to generate PDF.");
  });
});

