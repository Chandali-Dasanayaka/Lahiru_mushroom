// Additional JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
  // Add loading states for forms
  const forms = document.querySelectorAll('form');
  forms.forEach(form => {
      form.addEventListener('submit', function() {
          const submitBtn = form.querySelector('button[type="submit"]');
          if (submitBtn) {
              submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
              submitBtn.disabled = true;
          }
      });
  });
  
  // Add smooth hover effects
  const cards = document.querySelectorAll('.card, .product-card, .blog-card, .feature-card');
  cards.forEach(card => {
      card.addEventListener('mouseenter', function() {
          this.style.transform = 'translateY(-5px)';
      });
      
      card.addEventListener('mouseleave', function() {
          this.style.transform = 'translateY(0)';
      });
  });
});