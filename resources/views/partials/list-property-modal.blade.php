<!-- Shared List Your Property Modal -->
<div id="listPropertyModal" class="modalOverlay" style="display: none; position: fixed !important; inset: 0 !important; background: rgba(0, 0, 0, 0.65) !important; backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); z-index: 100000 !important; align-items: center !important; justify-content: center !important; padding: 24px 20px !important; overflow-y: auto !important;">
    <div class="modalContent" style="background: #ffffff; border-radius: 12px; width: 100%; max-width: 600px; max-height: calc(100vh - 48px) !important; overflow-y: auto !important; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3); position: relative !important; padding: 32px 30px; margin: auto !important;">
        <div class="modalHeader">
            <h2 class="modalTitle">LIST YOUR PROPERTY</h2>
            <button type="button" id="modalCloseBtn" class="modalCloseBtn" aria-label="Close modal" onclick="window.closeListModal()">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form id="modalLeadForm" class="modalFormGrid">
            <div>
                <label class="modalLabel">Name *</label>
                <input type="text" name="name" required placeholder="Your Name" class="modalInputField">
            </div>

            <div>
                <label class="modalLabel">Email *</label>
                <input type="email" name="email" required placeholder="your.email@example.com" class="modalInputField">
            </div>

            <div>
                <label class="modalLabel">Phone *</label>
                <div class="phoneUnifiedContainer" style="height: 44px !important;">
                    <div class="countryTriggerWrapper">
                        <button type="button" class="countryTriggerBtn" id="modalCountryBtn" aria-label="Country selector">
                            <span class="flagSlot" id="modalFlagSlot">
                                <img src="https://flagcdn.com/w40/pk.png" srcset="https://flagcdn.com/w80/pk.png 2x" width="22" height="15" alt="Pakistan" class="flagImgUniversal" style="border-radius:2px;object-fit:cover;display:inline-block;vertical-align:middle;box-shadow:0 1px 2px rgba(0,0,0,0.18);flex-shrink:0;">
                            </span>
                            <span class="caretDown"></span>
                        </button>
                        <ul class="countryDropdownMenu" id="modalCountryDropdown" style="display: none;"></ul>
                    </div>
                    <input type="tel" name="phone" id="modalPhoneInput" class="phoneInputField" value="+92 " placeholder="+92 300 1234567" required>
                </div>
            </div>

            <div>
                <label class="modalLabel">Property Type *</label>
                <select name="property_type" class="modalSelectField">
                    <option value="Villa" selected>Villa</option>
                    <option value="Apartment">Apartment</option>
                    <option value="Penthouse">Penthouse</option>
                    <option value="Compound">Compound</option>
                    <option value="Plot">Plot</option>
                    <option value="Showroom">Showroom</option>
                </select>
            </div>

            <div class="modalFullWidth">
                <label class="modalLabel">Attachment (Optional)</label>
                <input type="file" name="attachment" accept="image/*,.pdf" class="modalInputField">
                <p class="modalFileNote">
                    Upload floor plans, photos, or deed documents (Max 10MB).
                </p>
            </div>

            <div class="modalFullWidth">
                <label class="modalLabel">Comments / Specifications</label>
                <textarea name="comment" rows="3" placeholder="Tell us about the property (bedrooms, plot size, community, expected price)..." class="modalTextareaField"></textarea>
            </div>

            <div class="modalFullWidth">
                <button type="submit" class="modalSubmitBtn">
                    SUBMIT PROPERTY
                </button>
            </div>
        </form>

        <div id="modalSuccessBox" class="modalSuccessMessage" style="display: none;">
            ✓ Thank you! Your property listing inquiry has been received. Our luxury portfolio manager will reach out shortly.
        </div>
    </div>
</div>

<script>
if (!window.__fsListPropertyModalInit) {
    window.__fsListPropertyModalInit = true;

    window.openListModal = function() {
        const listModal = document.getElementById("listPropertyModal");
        if (listModal) {
            listModal.style.display = "flex";
            document.body.style.overflow = "hidden";
            if (typeof window.setupPhoneSelector === "function") {
                window.setupPhoneSelector("modalCountryBtn", "modalCountryDropdown", "modalFlagSlot", "modalPhoneInput");
            }
        }
    };

    window.closeListModal = function() {
        const listModal = document.getElementById("listPropertyModal");
        if (listModal) {
            listModal.style.display = "none";
            document.body.style.overflow = "";
        }
    };

    document.addEventListener("click", function(e) {
        const trigger = e.target.closest(".open-list-modal");
        if (trigger) {
            e.preventDefault();
            window.openListModal();
            return;
        }
        const listModal = document.getElementById("listPropertyModal");
        if (listModal && e.target === listModal) {
            window.closeListModal();
        }
    });

    document.addEventListener("keydown", function(e) {
        if (e.key === "Escape") {
            window.closeListModal();
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        const modalLeadForm = document.getElementById("modalLeadForm");
        if (!modalLeadForm || modalLeadForm.dataset.bound === "1") return;
        modalLeadForm.dataset.bound = "1";

        modalLeadForm.addEventListener("submit", async function(e) {
            e.preventDefault();
            const formData = new FormData(modalLeadForm);
            formData.append('source', 'Website');
            formData.append('sub_source', 'fsadvisory.pk');
            formData.append('page_url', window.location.href);
            formData.append('campaign_url', window.location.href);
            formData.append('utm_campaign', new URLSearchParams(window.location.search).get('utm_campaign') || '');
            formData.append('project', 'Saima Project');
            formData.append('developer', 'Saima Group');
            formData.append('community', 'Saima Project');
            formData.append('key_requirement', 'Property Listing Submission: ' + (formData.get('property_type') || ''));
            formData.append('activity_description', 'List Your Property Modal Submission');

            const submitBtn = modalLeadForm.querySelector("button[type='submit']");
            submitBtn.disabled = true;
            submitBtn.textContent = "SUBMITTING...";

            try {
                const resp = await fetch("/api/leads", {
                    method: "POST",
                    headers: {
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || ""
                    },
                    body: formData
                });

                if (resp.ok) {
                    window.location.href = "/thank-you";
                    return;
                }
                modalLeadForm.style.display = "none";
                document.getElementById("modalSuccessBox").style.display = "block";

                setTimeout(() => {
                    window.closeListModal();
                    modalLeadForm.reset();
                    modalLeadForm.style.display = "grid";
                    document.getElementById("modalSuccessBox").style.display = "none";
                    submitBtn.disabled = false;
                    submitBtn.textContent = "SUBMIT PROPERTY";
                }, 3000);
            } catch (err) {
                submitBtn.disabled = false;
                submitBtn.textContent = "SUBMIT PROPERTY";
                alert("Error submitting request. Please try again.");
            }
        });
    });
}
</script>

