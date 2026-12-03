/**
 * Access Phone & Communication
 * Admin Panel Javascript
 */

document.addEventListener('DOMContentLoaded', () => {
    // Confirm delete actions
    document.querySelectorAll('.confirm-delete').forEach(btn => {
        btn.addEventListener('click', (e) => {
            if (!confirm('Êtes-vous sûr de vouloir effectuer cette action de suppression ?')) {
                e.preventDefault();
            }
        });
    });

    // Fade out alerts after 4 seconds
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 4000);
    });
});
