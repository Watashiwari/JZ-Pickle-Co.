function openLoginModal()
{
    var modal = document.getElementById("loginModal");
    if (modal) {
        modal.style.display = "flex";
    }
}

function closeLoginModal()
{
    var modal = document.getElementById("loginModal");
    if (modal) {
        modal.style.display = "none";
    }
}

function openRegisterModal()
{
    closeLoginModal();
    var modal = document.getElementById("registerModal");
    if (modal) {
        modal.style.display = "flex";
    }
}

function closeRegisterModal()
{
    var modal = document.getElementById("registerModal");
    if (modal) {
        modal.style.display = "none";
    }
}

// ================= EDIT PROFILE MODAL =================

function openEditProfileModal()
{
    var modal = document.getElementById("editProfileModal");
    if (modal) {
        modal.style.display = "flex";
    }
}

function closeEditProfileModal()
{
    var modal = document.getElementById("editProfileModal");
    if (modal) {
        modal.style.display = "none";
    }
}

// ================= LOGOUT & WELCOME MODALS =================

function openLogoutModal()
{
    var modal = document.getElementById("logoutModal");
    if (modal) {
        modal.style.display = "flex";
    }
}

function closeLogoutModal()
{
    var modal = document.getElementById("logoutModal");
    if (modal) {
        modal.style.display = "none";
    }
}

function closeWelcomeModal()
{
    var modal = document.getElementById("welcomeModal");
    if (modal) {
        modal.style.display = "none";
    }
}

// ================= COURT BOOKING MODAL =================

function openBookModal(courtId, courtName, location, hourlyRate, status)
{
    var modal = document.getElementById("bookModal");
    if (!modal) return;

    var idInput = document.getElementById("bookModalCourtId");
    var titleEl = document.getElementById("bookModalCourtTitle");
    var metaEl = document.getElementById("bookModalCourtMeta");

    if (idInput) idInput.value = courtId || "";
    if (titleEl) titleEl.textContent = courtName || "Book Court";
    if (metaEl) {
        var rateFormatted = Number(hourlyRate || 0).toFixed(2);
        metaEl.innerHTML = "📍 " + (location || "") + " &nbsp;•&nbsp; 💵 ₱" + rateFormatted + "/hr &nbsp;•&nbsp; ✅ " + (status || "Available");
    }

    modal.style.display = "flex";
    updateBookModalTimes();
}

function closeBookModal()
{
    var modal = document.getElementById("bookModal");
    if (modal) {
        modal.style.display = "none";
    }
}

function pickBookModalTime(btn)
{
    if (!btn || btn.classList.contains("slot-unavailable") || btn.disabled) {
        return;
    }

    document.querySelectorAll("#bookModalTimeGrid .time-slot-pill").forEach(function(pill) {
        pill.classList.remove("active");
    });

    btn.classList.add("active");

    var timeInput = document.getElementById("bookModalSelectedTime");
    var noteEl = document.getElementById("bookModalSlotNote");
    if (timeInput) timeInput.value = btn.getAttribute("data-time") || "";
    if (noteEl) noteEl.textContent = "";
}

function updateBookModalTimes()
{
    var courtIdEl = document.getElementById("bookModalCourtId");
    var dateInput = document.getElementById("bookModalDate");
    var timeInput = document.getElementById("bookModalSelectedTime");
    var noteEl = document.getElementById("bookModalSlotNote");

    if (!courtIdEl || !dateInput || !timeInput) return;

    var courtId = Number(courtIdEl.value);
    var dateVal = dateInput.value;
    var slotsByCourt = window.bookedSlotsByCourt || {};
    var booked = Array.isArray(slotsByCourt[courtId]) ? slotsByCourt[courtId] : [];
    var anyUnavailable = false;

    timeInput.value = "";

    document.querySelectorAll("#bookModalTimeGrid .time-slot-pill").forEach(function(pill) {
        var timeVal = pill.getAttribute("data-time");
        var isTaken = booked.some(function(s) {
            return s.date === dateVal && s.time === timeVal;
        });

        pill.classList.remove("active");

        if (isTaken) {
            anyUnavailable = true;
            pill.classList.add("slot-unavailable");
            pill.disabled = true;
            pill.textContent = timeVal + " — Unavailable";
        } else {
            pill.classList.remove("slot-unavailable");
            pill.disabled = false;
            pill.textContent = timeVal;
        }
    });

    var firstOpen = document.querySelector("#bookModalTimeGrid .time-slot-pill:not(.slot-unavailable)");
    if (firstOpen) {
        pickBookModalTime(firstOpen);
        if (noteEl) {
            noteEl.textContent = anyUnavailable ? "Red slots are Unavailable and cannot be selected." : "";
        }
    } else if (noteEl) {
        noteEl.textContent = "Unavailable — All time slots for this date are already booked.";
    }
}

// ================= OPEN PLAY SESSIONS MODAL =================

function openOpenPlayModal(categoryTitle, venue, schedule, skillLevel)
{
    var modal = document.getElementById("openPlayModal");
    if (!modal) return;

    var titleEl = document.getElementById("openPlayModalTitle");
    var subEl = document.getElementById("openPlayModalSubtitle");
    var venueEl = document.getElementById("openPlayModalVenue");
    var schedEl = document.getElementById("openPlayModalSchedule");
    var skillEl = document.getElementById("openPlayModalSkill");
    var proceedBtn = document.getElementById("openPlayProceedBtn");

    if (titleEl) titleEl.textContent = categoryTitle || "Open Play Sessions";
    if (subEl) subEl.textContent = "Review session details below and proceed to Join Play.";
    if (venueEl) venueEl.textContent = venue || "";
    if (schedEl) schedEl.textContent = schedule || "";
    if (skillEl) skillEl.textContent = skillLevel || "";
    if (proceedBtn) {
        proceedBtn.href = "join_play.php?session=" + encodeURIComponent(categoryTitle || "");
    }

    modal.style.display = "flex";
}

function closeOpenPlayModal()
{
    var modal = document.getElementById("openPlayModal");
    if (modal) {
        modal.style.display = "none";
    }
}

// ================= JOIN TOURNAMENT MODAL =================

function openJoinTournamentModal(tournamentName, dateLabel, courtName, fee, tournamentId)
{
    var modal = document.getElementById("joinTournamentModal");
    if (!modal) return;

    var titleEl = document.getElementById("joinTournamentTitle");
    var metaEl = document.getElementById("joinTournamentMeta");
    var nameInput = document.getElementById("joinTournamentNameInput");
    var idInput = document.getElementById("joinTournamentIdInput");

    if (titleEl) titleEl.textContent = tournamentName || "Join Tournament";
    if (metaEl) {
        metaEl.innerHTML = "📅 " + (dateLabel || "") + " &nbsp;•&nbsp; 📍 " + (courtName || "") + " &nbsp;•&nbsp; 💵 ₱" + (fee || "0") + " Registration Fee";
    }
    if (nameInput) nameInput.value = tournamentName || "";
    if (idInput) idInput.value = tournamentId || "";

    modal.style.display = "flex";
}

function closeJoinTournamentModal()
{
    var modal = document.getElementById("joinTournamentModal");
    if (modal) {
        modal.style.display = "none";
    }
}

// ================= FAQ SEARCH & CATEGORY FILTER =================

var activeFaqCategory = "all";

function selectFaqCategory(category, btn)
{
    activeFaqCategory = category;

    document.querySelectorAll("#faqCategoryPills button").forEach(function(el) {
        el.classList.remove("active-faq-pill");
        el.classList.add("btn-outline-success");
    });

    if (btn) {
        btn.classList.add("active-faq-pill");
        btn.classList.remove("btn-outline-success");
    }

    filterFaqItems();
}

function filterFaqItems()
{
    var searchInput = document.getElementById("faqSearchInput");
    var items = document.querySelectorAll("#faqAccordion .accordion-item");
    var noResults = document.getElementById("faqNoResults");

    if (!items.length) {
        return;
    }

    var query = searchInput ? searchInput.value.toLowerCase().trim() : "";
    var visibleCount = 0;

    items.forEach(function(item) {
        var cat = item.getAttribute("data-category");
        var text = item.textContent.toLowerCase();

        var matchesCategory = (activeFaqCategory === "all" || cat === activeFaqCategory);
        var matchesSearch = (query === "" || text.includes(query));

        if (matchesCategory && matchesSearch) {
            item.style.display = "";
            visibleCount++;
        } else {
            item.style.display = "none";
        }
    });

    if (noResults) {
        noResults.style.display = (visibleCount === 0) ? "block" : "none";
    }
}

// ================= BOOKING POPUP & TIME SLOTS =================

function closePopup()
{
    var popup = document.getElementById("bookingErrorPopup") || document.querySelector(".popup-overlay");
    if (popup) {
        popup.style.display = "none";
    }
    if (window.history.replaceState) {
        var url = new URL(window.location.href);
        url.searchParams.delete("error");
        window.history.replaceState(null, "", url.toString());
    }
}

function closeCourtBookingPopup()
{
    var popup = document.getElementById("courtBookingPopup");
    if (popup) {
        popup.style.display = "none";
    }
    if (window.history.replaceState) {
        var url = new URL(window.location.href);
        url.searchParams.delete("error");
        window.history.replaceState(null, "", url.toString());
    }
}

function closeRegisterPopup()
{
    var popup = document.getElementById("tournamentRegisterPopup");
    if (popup) {
        popup.style.display = "none";
    }
    if (window.history.replaceState) {
        var url = new URL(window.location.href);
        url.searchParams.delete("error");
        window.history.replaceState(null, "", url.toString());
    }
}

function pickBookingTime(btn)
{
    if (!btn || btn.classList.contains("slot-unavailable") || btn.disabled) {
        return;
    }

    document.querySelectorAll(".time-slot-pill").forEach(function(pill) {
        pill.classList.remove("active");
    });

    btn.classList.add("active");

    var timeInput = document.getElementById("selectedTimeInput");
    var noteEl = document.getElementById("slotStatusNote");
    if (timeInput) {
        timeInput.value = btn.getAttribute("data-time") || "";
    }
    if (noteEl) {
        noteEl.textContent = "";
    }
}

function updateAvailableTimes()
{
    var dateInput = document.getElementById("bookingDate");
    var timeInput = document.getElementById("selectedTimeInput");
    var noteEl = document.getElementById("slotStatusNote");

    if (!dateInput || !timeInput) {
        return;
    }

    var booked = Array.isArray(window.bookedSlots) ? window.bookedSlots : [];
    var dateVal = dateInput.value;
    var anyUnavailable = false;

    timeInput.value = "";

    document.querySelectorAll(".time-slot-pill").forEach(function(pill) {
        var timeVal = pill.getAttribute("data-time");
        var isTaken = booked.some(function(s) {
            return s.date === dateVal && s.time === timeVal;
        });

        pill.classList.remove("active");

        if (isTaken) {
            anyUnavailable = true;
            pill.classList.add("slot-unavailable");
            pill.disabled = true;
            pill.textContent = timeVal + " — Unavailable";
        } else {
            pill.classList.remove("slot-unavailable");
            pill.disabled = false;
            pill.textContent = timeVal;
        }
    });

    var firstOpen = document.querySelector(".time-slot-pill:not(.slot-unavailable)");
    if (firstOpen) {
        pickBookingTime(firstOpen);
        if (noteEl) {
            noteEl.textContent = anyUnavailable ? "Red slots are Unavailable and cannot be selected." : "";
        }
    } else if (noteEl) {
        noteEl.textContent = "Unavailable — All time slots for this date are already booked.";
    }
}

document.addEventListener("DOMContentLoaded", function()
{
    var bookingForm = document.getElementById("bookingForm");
    if (bookingForm) {
        bookingForm.addEventListener("submit", function(e) {
            var timeInput = document.getElementById("selectedTimeInput");
            var noteEl = document.getElementById("slotStatusNote");
            if (!timeInput || !timeInput.value) {
                e.preventDefault();
                if (noteEl) {
                    noteEl.textContent = "Unavailable — Please choose an available time slot.";
                }
            }
        });

        updateAvailableTimes();
    }

    var bookModalForm = document.getElementById("bookModalForm");
    if (bookModalForm) {
        bookModalForm.addEventListener("submit", function(e) {
            var timeInput = document.getElementById("bookModalSelectedTime");
            var noteEl = document.getElementById("bookModalSlotNote");
            if (!timeInput || !timeInput.value) {
                e.preventDefault();
                if (noteEl) {
                    noteEl.textContent = "Unavailable — Please choose an available time slot.";
                }
            }
        });
    }
});

// ================= CLOSE MODALS WHEN CLICKING OUTSIDE =================

window.onclick = function(event)
{
    if (event.target == document.getElementById("loginModal"))
    {
        closeLoginModal();
    }

    if (event.target == document.getElementById("registerModal"))
    {
        closeRegisterModal();
    }

    if (event.target == document.getElementById("editProfileModal"))
    {
        closeEditProfileModal();
    }

    if (event.target == document.getElementById("tournamentModal") && typeof closeTournamentModal === "function")
    {
        closeTournamentModal();
    }

    if (event.target == document.getElementById("logoutModal"))
    {
        closeLogoutModal();
    }

    if (event.target == document.getElementById("welcomeModal"))
    {
        closeWelcomeModal();
    }

    if (event.target == document.getElementById("bookModal"))
    {
        closeBookModal();
    }

    if (event.target == document.getElementById("openPlayModal"))
    {
        closeOpenPlayModal();
    }

    if (event.target == document.getElementById("joinTournamentModal"))
    {
        closeJoinTournamentModal();
    }

    if (event.target == document.getElementById("bookingErrorPopup"))
    {
        closePopup();
    }

    if (event.target == document.getElementById("courtBookingPopup"))
    {
        closeCourtBookingPopup();
    }

    if (event.target == document.getElementById("tournamentRegisterPopup"))
    {
        closeRegisterPopup();
    }

    if (event.target == document.getElementById("addCourtModal"))
    {
        closeAddCourtModal();
    }

    if (event.target == document.getElementById("addUserModal"))
    {
        closeAddUserModal();
    }

    if (event.target == document.getElementById("addTournamentModal"))
    {
        closeAddTournamentModal();
    }

    if (event.target == document.getElementById("addSessionModal"))
    {
        closeAddSessionModal();
    }

    if (event.target == document.getElementById("deleteOpenPlayModal"))
    {
        closeDeleteModal();
    }

    if (event.target == document.getElementById("editCourtModal")) closeEditCourtModal();
    if (event.target == document.getElementById("editUserModal")) closeEditUserModal();
    if (event.target == document.getElementById("editTournamentModal")) closeEditTournamentModal();
    if (event.target == document.getElementById("editSessionModal")) closeEditSessionModal();

    if (event.target == document.getElementById("deleteCourtModal"))
    {
        closeDeleteCourtModal();
    }

    if (event.target == document.getElementById("deleteUserModal"))
    {
        closeDeleteUserModal();
    }

    if (event.target == document.getElementById("deleteTournamentModal"))
    {
        closeDeleteTournamentModal();
    }
}

// ================= ESC KEY =================

document.addEventListener("keydown", function(event)
{
    if (event.key === "Escape")
    {
        closeLoginModal();
        closeRegisterModal();
        closeEditProfileModal();
        closeLogoutModal();
        closeWelcomeModal();
        closeBookModal();
        closeOpenPlayModal();
        closeJoinTournamentModal();
        closePopup();
        closeCourtBookingPopup();
        closeRegisterPopup();
        if (typeof closeDeleteModal === "function") {
            closeDeleteModal();
        }
        if (typeof closeTournamentModal === "function") {
            closeTournamentModal();
        }
    }
});

// ================= ADMIN ADD MODALS =================

function openAddCourtModal()
{
    var modal = document.getElementById("addCourtModal");
    if (modal) {
        modal.style.display = "flex";
    }
}

function closeAddCourtModal()
{
    var modal = document.getElementById("addCourtModal");
    if (modal) {
        modal.style.display = "none";
    }
}

function openAddUserModal()
{
    var modal = document.getElementById("addUserModal");
    if (modal) {
        modal.style.display = "flex";
    }
}

function closeAddUserModal()
{
    var modal = document.getElementById("addUserModal");
    if (modal) {
        modal.style.display = "none";
    }
}

function openAddTournamentModal()
{
    var modal = document.getElementById("addTournamentModal");
    if (modal) {
        modal.style.display = "flex";
    }
}

function closeAddTournamentModal()
{
    var modal = document.getElementById("addTournamentModal");
    if (modal) {
        modal.style.display = "none";
    }
}

function openAddSessionModal()
{
    var modal = document.getElementById("addSessionModal");
    if (modal) {
        modal.style.display = "flex";
    }
}

function closeAddSessionModal()
{
    var modal = document.getElementById("addSessionModal");
    if (modal) {
        modal.style.display = "none";
    }
}

function openDeleteModal(openPlayId) {
    var modal = document.getElementById("deleteOpenPlayModal");
    var input = document.getElementById("deleteOpenPlayId");
    if (input) input.value = openPlayId;
    if (modal) modal.style.display = "flex";
}

function closeDeleteModal() {
    var modal = document.getElementById("deleteOpenPlayModal");
    if (modal) modal.style.display = "none";
}

function openDeleteCourtModal(courtId)
{
    var modal = document.getElementById("deleteCourtModal");
    var input = document.getElementById("deleteCourtId");
    if (input) input.value = courtId;
    if (modal) modal.style.display = "flex";
}

function closeDeleteCourtModal()
{
    var modal = document.getElementById("deleteCourtModal");
    if (modal) modal.style.display = "none";
}

function openDeleteUserModal(userId)
{
    var modal = document.getElementById("deleteUserModal");
    var input = document.getElementById("deleteUserId");
    if (input) input.value = userId;
    if (modal) modal.style.display = "flex";
}

function closeDeleteUserModal()
{
    var modal = document.getElementById("deleteUserModal");
    if (modal) modal.style.display = "none";
}

function openDeleteTournamentModal(tournamentId)
{
    var modal = document.getElementById("deleteTournamentModal");
    var input = document.getElementById("deleteTournamentId");
    if (input) input.value = tournamentId;
    if (modal) modal.style.display = "flex";
}

function closeDeleteTournamentModal()
{
    var modal = document.getElementById("deleteTournamentModal");
    if (modal) modal.style.display = "none";
}

// ================= ADMIN EDIT MODALS =================

function openEditCourtModal(button)
{
    var modal = document.getElementById("editCourtModal");
    if (!modal || !button) return;

    document.getElementById("editCourtId").value = button.getAttribute("data-id") || "";
    document.getElementById("editCourtName").value = button.getAttribute("data-name") || "";
    document.getElementById("editCourtLocation").value = button.getElementById ? (button.getAttribute("data-location") || "") : (button.getAttribute("data-location") || "");
    document.getElementById("editCourtRate").value = button.getAttribute("data-rate") || "";
    document.getElementById("editCourtStatus").value = button.getAttribute("data-status") || "Available";
    document.getElementById("editCourtCurrentImage").value = button.getAttribute("data-image") || "";

    modal.style.display = "flex";
}

function closeEditCourtModal()
{
    var modal = document.getElementById("editCourtModal");
    if (modal) modal.style.display = "none";
}

function openEditUserModal(button)
{
    var modal = document.getElementById("editUserModal");
    if (!modal || !button) return;

    document.getElementById("editUserId").value = button.getAttribute("data-id") || "";
    document.getElementById("editFirstName").value = button.getAttribute("data-first-name") || "";
    document.getElementById("editLastName").value = button.getAttribute("data-last-name") || "";
    document.getElementById("editUsername").value = button.getAttribute("data-username") || "";
    document.getElementById("editEmail").value = button.getAttribute("data-email") || "";
    document.getElementById("editContact").value = button.getAttribute("data-contact") || "";
    document.getElementById("editCity").value = button.getAttribute("data-city") || "";
    document.getElementById("editProvince").value = button.getAttribute("data-province") || "";
    document.getElementById("editRole").value = button.getAttribute("data-role") || "Player";

    modal.style.display = "flex";
}

function closeEditUserModal()
{
    var modal = document.getElementById("editUserModal");
    if (modal) modal.style.display = "none";
}

function openEditTournamentModal(button)
{
    var modal = document.getElementById("editTournamentModal");
    if (!modal || !button) return;

    document.getElementById("editTournamentId").value = button.getAttribute("data-id") || "";
    document.getElementById("editTournamentName").value = button.getAttribute("data-name") || "";
    document.getElementById("editTournamentCourtId").value = button.getAttribute("data-court-id") || "";
    document.getElementById("editTournamentDate").value = button.getAttribute("data-date") || "";
    document.getElementById("editTournamentDeadline").value = button.getAttribute("data-deadline") || "";
    document.getElementById("editTournamentStart").value = button.getAttribute("data-start") || "";
    document.getElementById("editTournamentEnd").value = button.getAttribute("data-end") || "";
    document.getElementById("editTournamentMaxPlayers").value = button.getAttribute("data-max-players") || "";
    document.getElementById("editTournamentFee").value = button.getAttribute("data-fee") || "";
    document.getElementById("editTournamentStatus").value = button.getAttribute("data-status") || "Upcoming";

    modal.style.display = "flex";
}

function closeEditTournamentModal()
{
    var modal = document.getElementById("editTournamentModal");
    if (modal) modal.style.display = "none";
}

function openEditSessionModal(button)
{
    var modal = document.getElementById("editSessionModal");
    if (!modal || !button) return;

    document.getElementById("editSessionId").value = button.getAttribute("data-id") || "";
    document.getElementById("editSessionTitle").value = button.getAttribute("data-title") || "";
    document.getElementById("editSessionCourt").value = button.getAttribute("data-court") || "";
    document.getElementById("editSessionDate").value = button.getAttribute("data-date") || "";
    document.getElementById("editSessionSkill").value = button.getAttribute("data-skill") || "All Levels";
    document.getElementById("editSessionStart").value = button.getAttribute("data-start") || "";
    document.getElementById("editSessionEnd").value = button.getAttribute("data-end") || "";
    document.getElementById("editSessionMaxPlayers").value = button.getAttribute("data-max-players") || "";
    document.getElementById("editSessionStatus").value = button.getAttribute("data-status") || "Available";

    modal.style.display = "flex";
}

function closeEditSessionModal()
{
    var modal = document.getElementById("editSessionModal");
    if (modal) modal.style.display = "none";
}