<footer class="bg-black">
<div class="container text-center p-4">
    <small class="m-0 text-white">	&#169; 2025 Best Internet Offers. All Rights Reserved. Our commitment goes beyond great service. We ensure your experience is secure, accessible, and trustworthy. Review our policies to see how we protect your privacy and continually improve our services for you.</small>
</div>
</footer>
</body>
<script>
    const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll(".nav-link");

window.addEventListener("scroll", () => {
  let current = "";
  
  sections.forEach(section => {
    const sectionTop = section.offsetTop - 80; // navbar ka height adjust karo
    if (pageYOffset >= sectionTop) {
      current = section.getAttribute("id");
    }
  });

  navLinks.forEach(link => {
    link.classList.remove("active");
    if (link.getAttribute("href") === `#${current}`) {
      link.classList.add("active");
    }
  });
});

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</html>