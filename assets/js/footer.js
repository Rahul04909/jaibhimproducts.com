document.addEventListener('DOMContentLoaded', () => {
  const footerHeaders = document.querySelectorAll('.footer-col-header');

  footerHeaders.forEach(header => {
    header.addEventListener('click', () => {
      // Accordion effect only active on mobile viewports (< 768px)
      if (window.innerWidth <= 768) {
        const parentCol = header.parentElement;
        
        // Check if current accordion is open
        const isOpen = parentCol.classList.contains('open');

        // Toggle state
        if (isOpen) {
          parentCol.classList.remove('open');
        } else {
          // Optional: Close other open footer accordion columns first for accordion clarity
          document.querySelectorAll('.footer-col-links').forEach(col => {
            col.classList.remove('open');
          });
          
          parentCol.classList.add('open');
        }
      }
    });
  });
});
