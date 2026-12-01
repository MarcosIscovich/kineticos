import { ref, computed } from 'vue';

export function useCalendarSchedule(selectedScheduleDateObj) {
  const isMonthCalendarModalOpen = ref(false);
  const calendarBaseMonthOffset = ref(0);
  const selectedScheduleDateIso = ref(new Date().toISOString().split('T')[0]);

  const toIso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;

  const calendarTwoMonths = computed(() => {
    const result = [];
    const now = new Date();
    const todayIso = toIso(now);
    const selIso = toIso(selectedScheduleDateObj.value);

    const monthNames = [
      'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
      'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
    ];

    for (let m = 0; m < 2; m++) {
      const targetMonthDate = new Date(now.getFullYear(), now.getMonth() + calendarBaseMonthOffset.value + m, 1);
      const year = targetMonthDate.getFullYear();
      const month = targetMonthDate.getMonth();
      const monthTitle = `${monthNames[month]} ${year}`;
      const totalDays = new Date(year, month + 1, 0).getDate();

      let firstDayIndex = targetMonthDate.getDay() - 1;
      if (firstDayIndex === -1) firstDayIndex = 6;

      const days = [];
      for (let d = 1; d <= totalDays; d++) {
        const iso = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
        days.push({
          day: d,
          year,
          month,
          iso,
          isToday: iso === todayIso,
          isSelected: iso === selIso
        });
      }

      result.push({ year, month, monthTitle, firstDayIndex, days });
    }
    return result;
  });

  const openMonthCalendarModal = () => {
    calendarBaseMonthOffset.value = 0;
    isMonthCalendarModalOpen.value = true;
  };

  const navigateCalendarMonths = (delta) => {
    calendarBaseMonthOffset.value += delta;
  };

  const selectMonthCalendarDay = (dayObj) => {
    selectedScheduleDateObj.value = new Date(dayObj.year, dayObj.month, dayObj.day);
    selectedScheduleDateIso.value = toIso(selectedScheduleDateObj.value);
    isMonthCalendarModalOpen.value = false;
  };

  const onScheduleDateIsoChange = () => {
    if (selectedScheduleDateIso.value) {
      const parts = selectedScheduleDateIso.value.split('-');
      selectedScheduleDateObj.value = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
    }
  };

  const scheduleDatePills = computed(() => {
    const pills = [];
    const base = new Date(selectedScheduleDateObj.value);
    const days = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
    const months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    const todayIsoStr = toIso(new Date());

    for (let i = -15; i <= 15; i++) {
      const d = new Date(base);
      d.setDate(d.getDate() + i);
      const iso = toIso(d);
      pills.push({
        dateObj: d,
        isoStr: iso,
        dayOfWeek: days[d.getDay()],
        dayNum: d.getDate(),
        monthName: months[d.getMonth()],
        isSelected: i === 0,
        isToday: iso === todayIsoStr
      });
    }
    return pills;
  });

  const selectSchedulePill = (dateObj) => {
    selectedScheduleDateObj.value = new Date(dateObj);
    selectedScheduleDateIso.value = toIso(selectedScheduleDateObj.value);
  };

  return {
    isMonthCalendarModalOpen,
    calendarBaseMonthOffset,
    selectedScheduleDateIso,
    calendarTwoMonths,
    openMonthCalendarModal,
    navigateCalendarMonths,
    selectMonthCalendarDay,
    onScheduleDateIsoChange,
    scheduleDatePills,
    selectSchedulePill
  };
}
