const bookingForm = document.getElementById("bookingForm");
    const bookingDate = document.getElementById("booking_date");
    const bookingTime = document.getElementById("booking_time");

    const availableHours = [
      "10:00",
      "11:00",
      "12:00",
      "13:00",
      "14:00",
      "15:00",
      "16:00",
      "17:00",
      "18:00",
      "19:00",
      "20:00",
      "21:00"
    ];

    function setMinDate() {
      const today = new Date();
      const year = today.getFullYear();
      const month = String(today.getMonth() + 1).padStart(2, "0");
      const day = String(today.getDate()).padStart(2, "0");
      bookingDate.min = `${year}-${month}-${day}`;
    }

    function populateTimeOptions() {
      bookingTime.innerHTML = '<option value="">Select a Time</option>';

      availableHours.forEach(hour => {
        const option = document.createElement("option");
        option.value = hour;
        option.textContent = hour;
        bookingTime.appendChild(option);
      });
    }

    function isSunday(dateString) {
      const selectedDate = new Date(dateString + "T00:00:00");
      return selectedDate.getDay() === 0;
    }

    setMinDate();
    populateTimeOptions();

    bookingDate.addEventListener("change", function () {
      if (bookingDate.value && isSunday(bookingDate.value)) {
        alert("Bookings are not available on Sundays.");
        bookingDate.value = "";
      }
    });

    bookingForm.addEventListener("submit", function (e) {
      const selectedDate = bookingDate.value;
      const selectedTime = bookingTime.value;

      if (!selectedDate || !selectedTime) {
        alert("Please select both a valid date and time.");
        e.preventDefault();
        return;
      }

      if (isSunday(selectedDate)) {
        alert("Bookings are not available on Sundays.");
        e.preventDefault();
        return;
      }

      if (!availableHours.includes(selectedTime)) {
        alert("Please select a valid booking time.");
        e.preventDefault();
      }
    });