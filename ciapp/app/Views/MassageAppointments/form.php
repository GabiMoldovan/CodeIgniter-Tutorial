<?= csrf_field() ?>
<input type="hidden" name="id" id="appointment_id">

<label>Name</label>
<input type="text" name="name" required maxlength="255" value="<?= old("name") ?>">

<label>Appointment Date</label>
<input type="date" name="appointment_date" id="appointment_date" required value="<?= old("appointment_date") ?>">

<style>
    .time-field{
        position: relative;
    }

    .time-field input{
        width: 100%;
        padding-right: 40px; /* spațiu pentru icon */
    }

    .time-icon{
        position: absolute;
        right: 8px;
        top: 0%;
        border: 0;
        background: transparent;
        cursor: pointer;
        font-size: 18px;
        line-height: 1;
        opacity: .75;
    }

    .time-icon:hover{
        opacity: 1;
    }

    .hour-suggestions {
        position: absolute;
        left: 0;
        right: 0;
        z-index: 10000;
        background: white;
        border: 1px solid #ddd;
        border-radius: 4px;
        max-height: 200px;
        overflow-y: auto;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        /* Elimină orice animație */
        transition: none !important;
        animation: none !important;
    }

    .hour-suggestions li{
        padding: 8px 12px;
        cursor: pointer;
    }

    .hour-suggestions li:hover{
        background: rgba(54,153,255,.12);
    }

    /* Stil pentru scrollbar mai frumos */
    .hour-suggestions::-webkit-scrollbar {
        width: 6px;
    }

    .hour-suggestions::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .hour-suggestions::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 3px;
    }

    .hour-suggestions::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

</style>
<label>Appointment Hour</label>
<div class="time-field">
    <input
            type="text"
            name="appointment_hour"
            id="appointment_hour"
            placeholder="HH:MM"
            autocomplete="off"
            required
    />

    <button type="button" id="toggleHourSuggestions" class="time-icon" aria-label="Pick time">
        🕒
    </button>

    <ul id="hourSuggestions" class="hour-suggestions" hidden></ul>
</div>


<label>Description</label>
<textarea name="description" rows="4" required><?= old("description") ?></textarea>

<div class="fc-modal-actions">
    <button type="button" id="closeModal">Cancel</button>
    <button type="submit">Save</button>
</div>
