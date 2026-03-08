        function switchTab(tabName, event) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });

            // Deactivate all buttons
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab
            const tab = document.getElementById(tabName);
            if (tab) tab.classList.add('active');

            // Activate clicked button (use event if provided, otherwise find button by onclick)
            let targetBtn = (event && event.target) ? event.target : document.querySelector(`.tab-button[onclick="switchTab('${tabName}')"]`);
            if (targetBtn && !targetBtn.classList.contains('tab-button')) {
                targetBtn = targetBtn.closest('.tab-button');
            }
            if (targetBtn) targetBtn.classList.add('active');
        }

        function showAlert(message, type = 'success') {
            const alertContainer = document.getElementById('alertContainer');
            const alertDiv = document.createElement('div');
            alertDiv.className = type;
            alertDiv.textContent = message;
            alertContainer.innerHTML = '';
            alertContainer.appendChild(alertDiv);
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }

        // API functions removed - no longer used
        
        function loadCoursReservations() {
            const status = document.getElementById('coursStatusFilter')?.value || '';
            const date = document.getElementById('coursDateFilter')?.value || '';
            const container = document.getElementById('coursTableContainer');
            if (!container) return;
            container.classList.remove('error');
            container.classList.add('loading');
            container.textContent = 'Chargement...';

            // Placeholder behaviour: replace with real fetch to backend when available
            setTimeout(() => {
                document.getElementById('coursTotalCount').textContent = '0';
                document.getElementById('coursPendingCount').textContent = '0';
                document.getElementById('coursConfirmedCount').textContent = '0';
                container.classList.remove('loading');
                container.innerHTML = '<div class="empty">Aucune réservation trouvée.</div>';
            }, 250);
        }

        function loadAtelierReservations() {
            const status = document.getElementById('atelierStatusFilter')?.value || '';
            const date = document.getElementById('atelierDateFilter')?.value || '';
            const container = document.getElementById('atelierTableContainer');
            if (!container) return;
            container.classList.remove('error');
            container.classList.add('loading');
            container.textContent = 'Chargement...';

            // Placeholder behaviour: replace with real fetch to backend when available
            setTimeout(() => {
                document.getElementById('atelierTotalCount').textContent = '0';
                document.getElementById('atelierPendingCount').textContent = '0';
                document.getElementById('atelierConfirmedCount').textContent = '0';
                container.classList.remove('loading');
                container.innerHTML = '<div class="empty">Aucune réservation trouvée.</div>';
            }, 250);
        }

        // Ensure functions are available on the global window object for inline onclick handlers
        if (typeof window !== 'undefined') {
            window.loadCoursReservations = loadCoursReservations;
            window.loadAtelierReservations = loadAtelierReservations;
            window.switchTab = switchTab;
            window.showAlert = showAlert;
        }