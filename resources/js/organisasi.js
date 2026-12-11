document.addEventListener("DOMContentLoaded", function () {
    function getCsrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.getAttribute("content")) {
            return meta.getAttribute("content");
        }
        var input = document.querySelector('input[name="_token"]');
        return input ? input.value : "";
    }

    function normalizePayload(resp) {
        if (!resp || !resp.ok) return null;
        return resp.data ? resp.data : resp;
    }

    function makeInitials(name) {
        var cleaned = String(name || "").trim();
        if (!cleaned) return "WG";
        var parts = cleaned.split(/\s+/).slice(0, 2);
        var out = "";
        for (var i = 0; i < parts.length; i++) {
            if (parts[i]) out += parts[i].charAt(0).toUpperCase();
        }
        return out || "WG";
    }

    function postSocial(action, payload) {
        var fd = new FormData();
        fd.append("action", action);
        Object.keys(payload || {}).forEach(function (k) {
            fd.append(k, payload[k]);
        });

        var headers = {
            "X-Requested-With": "XMLHttpRequest"
        };
        var token = getCsrfToken();
        if (token) {
            headers["X-CSRF-TOKEN"] = token;
        }

        return fetch("/organisasi/api", {
            method: "POST",
            headers: headers,
            body: fd,
            credentials: "same-origin"
        }).then(function (res) {
            return res.json();
        });
    }

    // Slideshow untuk kartu kegiatan / feed dengan animasi transisi
    document.querySelectorAll(".js-slideshow").forEach(function (slider) {
        var track = slider.querySelector(".js-slides-track, .slideshow-track");
        var slides = slider.querySelectorAll(".slideshow-slide, .js-slide");
        var dots = slider.querySelectorAll(".js-slide-dot, .js-dot");
        var prevBtn = slider.querySelector(".js-prev-slide");
        var nextBtn = slider.querySelector(".js-next-slide");
        var currentIndex = 0;
        var timerId = null;

        if (!slides.length) return;

        function showSlide(index, animate) {
            if (animate === undefined) animate = true;
            currentIndex = (index + slides.length) % slides.length;

            if (track) {
                track.style.transition = animate
                    ? "transform 0.45s cubic-bezier(0.22, 1, 0.36, 1)"
                    : "none";
                track.style.transform = "translate3d(-" + (currentIndex * 100) + "%, 0, 0)";
            }

            slides.forEach(function (slide, idx) {
                var active = idx === currentIndex;
                slide.classList.toggle("is-active", active);
                if (!track) {
                    slide.style.display = active ? "block" : "none";
                    slide.style.opacity = active ? "1" : "0";
                    slide.style.transition = animate ? "opacity 0.35s ease" : "none";
                }
            });

            dots.forEach(function (dot, idx) {
                dot.classList.toggle("is-active", idx === currentIndex);
            });
        }

        function startAutoPlay() {
            stopAutoPlay();
            if (slides.length > 1) {
                timerId = setInterval(function () {
                    showSlide(currentIndex + 1, true);
                }, 4000);
            }
        }

        function stopAutoPlay() {
            if (timerId) {
                clearInterval(timerId);
                timerId = null;
            }
        }

        dots.forEach(function (dot, idx) {
            dot.addEventListener("click", function () {
                showSlide(idx, true);
                startAutoPlay();
            });
        });

        if (prevBtn) {
            prevBtn.addEventListener("click", function () {
                showSlide(currentIndex - 1, true);
                startAutoPlay();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener("click", function () {
                showSlide(currentIndex + 1, true);
                startAutoPlay();
            });
        }

        slider.addEventListener("mouseenter", stopAutoPlay);
        slider.addEventListener("mouseleave", startAutoPlay);

        showSlide(0, false);
        startAutoPlay();
    });

    // Modal konfirmasi hapus komentar
    var deleteModal = document.getElementById("orgDeleteModal");
    var deletePreview = document.getElementById("orgDeleteModalPreview");
    var cancelDeleteBtn = document.getElementById("orgCancelDeleteBtn");
    var confirmDeleteBtn = document.getElementById("orgConfirmDeleteBtn");
    var pendingDelete = null;

    function closeDeleteModal() {
        if (deleteModal) {
            deleteModal.classList.remove("is-open");
        }
        pendingDelete = null;
    }

    function openDeleteModal(ctx) {
        pendingDelete = ctx;
        if (deletePreview) {
            var who = ctx.author ? ctx.author + ": " : "";
            deletePreview.textContent = '"' + who + (ctx.text || "Komentar") + '"';
        }
        if (deleteModal) {
            deleteModal.classList.add("is-open");
        }
        if (confirmDeleteBtn) {
            setTimeout(function () { confirmDeleteBtn.focus(); }, 60);
        }
    }

    if (cancelDeleteBtn) {
        cancelDeleteBtn.addEventListener("click", closeDeleteModal);
    }

    if (deleteModal) {
        deleteModal.addEventListener("click", function (e) {
            if (e.target === deleteModal) {
                closeDeleteModal();
            }
        });
    }

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && deleteModal && deleteModal.classList.contains("is-open")) {
            closeDeleteModal();
        }
    });

    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener("click", function () {
            if (!pendingDelete) return;
            var ctx = pendingDelete;
            confirmDeleteBtn.disabled = true;

            postSocial("delete_comment", {
                post_id: ctx.postId,
                comment_id: String(ctx.commentId || 0)
            })
                .then(function (resp) {
                    confirmDeleteBtn.disabled = false;
                    var data = normalizePayload(resp);
                    if (data) {
                        if (ctx.nameInput) {
                            ctx.nameInput.value = "";
                        }
                        renderComments(ctx.list, ctx.commentCountEl, data.comments || [], ctx.onDelete);
                    } else if (resp && resp.message) {
                        window.alert(resp.message);
                    }
                    closeDeleteModal();
                })
                .catch(function () {
                    confirmDeleteBtn.disabled = false;
                    closeDeleteModal();
                });
        });
    }

    function renderComments(listEl, countEl, comments, onDeleteCallback) {
        if (!listEl) return;
        listEl.innerHTML = "";
        for (var i = 0; i < comments.length; i++) {
            var c = comments[i] || {};
            var cId = Number(c.id) || 0;
            var author = String(c.author_name || c.author || "Warga Gardenia");
            var text = String(c.comment_text || c.text || "");
            var timeStr = String(c.created_at || c.time || "Baru saja");
            var canDelete = Boolean(c.can_delete);

            var itemEl = document.createElement("div");
            itemEl.className = "fb-comment-item";
            itemEl.setAttribute("data-comment-id", String(cId));
            itemEl.setAttribute("data-comment-index", String(i));

            var avatarEl = document.createElement("span");
            avatarEl.className = "fb-avatar fb-comment-avatar";
            avatarEl.textContent = makeInitials(author);

            var bodyEl = document.createElement("div");
            bodyEl.className = "fb-comment-body";

            var bubbleEl = document.createElement("div");
            bubbleEl.className = "fb-bubble";

            var authorEl = document.createElement("div");
            authorEl.className = "fb-comment-author";
            authorEl.textContent = author;

            var pEl = document.createElement("p");
            pEl.textContent = text;

            var metaEl = document.createElement("div");
            metaEl.className = "fb-comment-meta";

            var timeSpan = document.createElement("span");
            timeSpan.textContent = timeStr;
            metaEl.appendChild(timeSpan);

            if (canDelete) {
                var delBtn = document.createElement("button");
                delBtn.type = "button";
                delBtn.className = "fb-mini-like js-delete-comment-btn";
                delBtn.setAttribute("data-comment-id", String(cId));
                delBtn.setAttribute("data-comment-index", String(i));
                delBtn.style.color = "#dc2626";
                delBtn.textContent = "Hapus";
                (function (commentIdVal, idxVal, authorVal, textVal) {
                    delBtn.addEventListener("click", function () {
                        if (typeof onDeleteCallback === "function") {
                            onDeleteCallback(commentIdVal, idxVal, authorVal, textVal);
                        }
                    });
                })(cId, i, author, text);
                metaEl.appendChild(delBtn);
            }

            bubbleEl.appendChild(authorEl);
            bubbleEl.appendChild(pEl);
            bodyEl.appendChild(bubbleEl);
            bodyEl.appendChild(metaEl);
            itemEl.appendChild(avatarEl);
            itemEl.appendChild(bodyEl);
            listEl.appendChild(itemEl);
        }
        if (countEl) {
            countEl.textContent = String(comments.length);
        }
    }

    function applyLikeState(likeBtn, likeCountEl, likes, liked, canUnlike) {
        if (likeCountEl) {
            likeCountEl.textContent = String(Number(likes) || 0);
        }
        if (likeBtn) {
            var isLikedByThisDevice = Boolean(liked);
            var allowUnlike = typeof canUnlike === "boolean" ? canUnlike : isLikedByThisDevice;
            likeBtn.classList.toggle("is-liked", isLikedByThisDevice);
            likeBtn.dataset.canUnlike = allowUnlike ? "1" : "0";
            var icon = likeBtn.querySelector("i");
            if (icon) {
                icon.className = isLikedByThisDevice ? "bi bi-hand-thumbs-up-fill" : "bi bi-hand-thumbs-up";
            }
        }
    }

    document.querySelectorAll(".js-fb-post").forEach(function (box) {
        var postId = box.getAttribute("data-post-id") || "";
        var likeBtn = box.querySelector(".js-like-btn");
        var likeCountEl = box.querySelector(".js-like-count");
        var commentCountEl = box.querySelector(".js-comment-count");
        var focusBtn = box.querySelector(".js-focus-comment-btn");
        var form = box.querySelector(".js-comment-form");
        var nameInput = box.querySelector(".js-comment-name");
        var textInput = box.querySelector(".js-comment-input");
        var list = box.querySelector(".js-comment-list");

        function handleDeleteComment(commentId, idx, authorVal, textVal) {
            openDeleteModal({
                postId: postId,
                commentId: commentId,
                idx: idx,
                author: authorVal || "",
                text: textVal || "",
                list: list,
                commentCountEl: commentCountEl,
                nameInput: nameInput,
                onDelete: handleDeleteComment
            });
        }

        if (list) {
            list.querySelectorAll(".js-delete-comment-btn").forEach(function (btn) {
                var cId = Number(btn.getAttribute("data-comment-id")) || 0;
                var idx = Number(btn.getAttribute("data-comment-index")) || 0;
                var itemNode = btn.closest(".fb-comment-item");
                var aText = itemNode && itemNode.querySelector(".fb-comment-author") ? itemNode.querySelector(".fb-comment-author").textContent : "";
                var cText = itemNode && itemNode.querySelector(".fb-bubble p") ? itemNode.querySelector(".fb-bubble p").textContent : "";
                btn.addEventListener("click", function () {
                    handleDeleteComment(cId, idx, aText, cText);
                });
            });
        }

        if (postId) {
            postSocial("fetch", { post_id: postId }).then(function (resp) {
                var data = normalizePayload(resp);
                if (!data) return;
                var likesNum = typeof data.likes_count !== "undefined" ? data.likes_count : data.likes;
                applyLikeState(likeBtn, likeCountEl, likesNum, data.liked, data.can_unlike);
                renderComments(list, commentCountEl, data.comments || [], handleDeleteComment);
            }).catch(function () {});
        }

        if (likeBtn) {
            likeBtn.addEventListener("click", function () {
                postSocial("toggle_like", { post_id: postId }).then(function (resp) {
                    var data = normalizePayload(resp);
                    if (data) {
                        var likesNum = typeof data.likes_count !== "undefined" ? data.likes_count : data.likes;
                        applyLikeState(
                            likeBtn,
                            likeCountEl,
                            likesNum,
                            data.liked,
                            data.can_unlike
                        );
                    }
                }).catch(function () {});
            });
        }

        if (focusBtn && textInput) {
            focusBtn.addEventListener("click", function () {
                textInput.focus();
            });
        }

        if (form && textInput && list) {
            form.addEventListener("submit", function (e) {
                e.preventDefault();
                var text = textInput.value.trim();
                if (!text) return;
                var author = (nameInput && nameInput.value.trim()) ? nameInput.value.trim() : "Warga Gardenia";

                postSocial("add_comment", {
                    post_id: postId,
                    author_name: author,
                    comment_text: text
                }).then(function (resp) {
                    var data = normalizePayload(resp);
                    if (data) {
                        renderComments(list, commentCountEl, data.comments || [], handleDeleteComment);
                    }
                    textInput.value = "";
                    if (nameInput) {
                        nameInput.value = "";
                    }
                }).catch(function () {
                    textInput.value = "";
                    if (nameInput) {
                        nameInput.value = "";
                    }
                });
            });
        }
    });
});