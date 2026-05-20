document.addEventListener('alpine:init', () => {
    Alpine.data('tutorNotifications', (initial = {}) => ({
        showNotif: false,
        showModal: false,
        selectedNotif: null,
        unreadCount: initial.unreadCount ?? 0,
        items: initial.items ?? [],
        csrfToken: initial.csrfToken ?? '',

        init() {
            if (initial.userId && window.Echo) {
                window.Echo.private(`App.Models.User.${initial.userId}`).notification(
                    (notification) => this.handleBroadcast(notification),
                );
            }
        },

        handleBroadcast(notification) {
            this.prependItem({
                id: notification.id,
                read: false,
                data: {
                    title: notification.title,
                    message: notification.message,
                    url: notification.url,
                    schedule_title: notification.schedule_title,
                    student_name: notification.student_name,
                    date: notification.date,
                    time: notification.time,
                },
                timeLabel: 'Baru saja',
            });
        },

        prependItem(item) {
            if (item.id && this.items.some((i) => i.id === item.id)) {
                return;
            }

            this.items.unshift(item);

            if (!item.read) {
                this.unreadCount++;
            }
        },

        openNotification(item) {
            const dataObj = item.data ?? {};
            let relativeUrl = dataObj.url || '#';

            if (relativeUrl !== '#') {
                try {
                    const urlObj = new URL(relativeUrl, window.location.origin);
                    relativeUrl = urlObj.pathname + urlObj.search;
                } catch (e) {
                    // keep original url
                }
            }

            this.selectedNotif = { ...dataObj, url: relativeUrl };
            this.showModal = true;
            this.showNotif = false;

            if (!item.read && item.id) {
                item.read = true;

                fetch(`/notifications/${item.id}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                    },
                })
                    .then((res) => res.json())
                    .then((data) => {
                        if (data.success && this.unreadCount > 0) {
                            this.unreadCount--;
                        }
                    });
            }
        },
    }));
});
