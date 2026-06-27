    </div>
  </div>
</div>

<script>
const admToggle = document.getElementById('admMobileToggle');
const admSidebar = document.getElementById('admSidebar');
if (admToggle && admSidebar) {
  admToggle.addEventListener('click', () => admSidebar.classList.toggle('open'));
}
</script>
</body>
</html>
