<footer> 
<p>&copy; 2026 - Tous droits réservés</p> 
</footer> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Ajuste la position de la sidebar pour qu'elle commence juste sous le menu (nav)
function adjustSidebar() {
	var header = document.querySelector('header.banniere');
	var menu = document.querySelector('nav');
	var sidebar = document.querySelector('.sidebar');
	var main = document.querySelector('.main-content');
	if (!sidebar) return;

	// calculer l'offset à partir du bas du menu si présent, sinon du bas de l'en-tête
	var menuRect = menu ? menu.getBoundingClientRect() : null;
	var headerRect = header ? header.getBoundingClientRect() : null;
	var topOffset = 0;
	if (menuRect) {
		topOffset = menuRect.bottom;
	} else if (headerRect) {
		topOffset = headerRect.bottom;
	}

	if (window.innerWidth > 768) {
		// Position as absolute within the document so the sidebar scrolls with the page
		var menuOffsetTop = 0;
		if (menu) {
			var rect = menu.getBoundingClientRect();
			menuOffsetTop = rect.top + window.pageYOffset;
		} else if (header) {
			var hrect = header.getBoundingClientRect();
			menuOffsetTop = hrect.top + window.pageYOffset + (header.offsetHeight || 0);
		}
		var topInDocument = Math.round(menuOffsetTop + (menu ? menu.offsetHeight : (header ? header.offsetHeight : 0)));
		sidebar.style.position = 'absolute';
		sidebar.style.top = topInDocument + 'px';
		sidebar.style.height = 'auto';
		// ensure main content margin matches sidebar width
		main && (main.style.marginLeft = (sidebar.getBoundingClientRect().width + 20) + 'px');
	} else {
		// on small screens let sidebar be static
		sidebar.style.position = 'relative';
		sidebar.style.top = '';
		sidebar.style.height = '';
		main && (main.style.marginLeft = '0');
	}
}

window.addEventListener('load', adjustSidebar);
window.addEventListener('resize', adjustSidebar);
</script>
</body> 
</html> 