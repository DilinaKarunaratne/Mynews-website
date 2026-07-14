// ============================================
// 1. CONTACT FORM VALIDATION
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            // Get values
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();

            // Validate Name
            if (name === '') {
                alert('⚠️ කරුණාකර ඔබගේ නම ඇතුළත් කරන්න!');
                e.preventDefault();
                return;
            }

            // Validate Email
            if (email === '') {
                alert('⚠️ කරුණාකර ඔබගේ විද්‍යුත් තැපෑල ඇතුළත් කරන්න!');
                e.preventDefault();
                return;
            }

            // Validate Email Format
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                alert('⚠️ කරුණාකර නිවැරදි විද්‍යුත් තැපෑලක් ඇතුළත් කරන්න! (e.g., name@domain.com)');
                e.preventDefault();
                return;
            }

            // Validate Message
            if (message === '') {
                alert('⚠️ කරුණාකර පණිවිඩයක් ඇතුළත් කරන්න!');
                e.preventDefault();
                return;
            }

            // If all valid
            alert('✅ ස්තුතියි! ඔබගේ පණිවිඩය සාර්ථකව යවන ලදී!');
        });
    }
});

// ============================================
// 2. DELETE CONFIRMATION FOR ADMIN
// ============================================
function confirmDelete() {
    return confirm('⚠️ ඔබට මෙම පුවත ස්ථිරවම මකා දැමීමට අවශ්‍යද?');
}

// ============================================
// 3. WELCOME MESSAGE (console එකට)
// ============================================
console.log('📰 Welcome to News Website!');
console.log('🔧 Admin Panel: http://localhost/news_website/admin.php');