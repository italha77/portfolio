  <!-- Load Scripts Start -->
    <script src="<?php echo base_url() ?>assets/js/libs.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/app.min.js"></script>
    <script>
      const statsCounter1 = new countUp.CountUp("stats-counter-1", 40, optionsPlus);
      const statsCounter2 = new countUp.CountUp("stats-counter-2", 80, optionsPercent);
      const statsCounter3 = new countUp.CountUp("stats-counter-3", 3, optionsPlus);
      const statsCounter4 = new countUp.CountUp("stats-counter-4", 50, optionsPlus);
      statsCounter1.start();
      statsCounter2.start();
      statsCounter3.start();
      statsCounter4.start();
    </script>
    <!-- Load Scripts End -->