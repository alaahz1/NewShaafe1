!(function() {
  'use strict';

  function DoctorScheduleController($scope, $rootScope, $state, $timeout, Service, UtilityService, UtilityFactory,uiCalendarConfig,$filter) {

    var calendarLocale = UtilityFactory.calendarLocale();
    $scope.durations = UtilityFactory.scheduleDuration();
    $scope.startTimes = angular.copy(UtilityFactory.schedulStartTime());
    $scope.endTimes = angular.copy(UtilityFactory.schedulEndTime());
    // $scope.schedulFormObj = {start_time: '', end_time: '', duration: '', clinic_id: '', days: '', doctor_id: '',timezone: UtilityService.currentTimezone()};
    $scope.schedulFormObj = {start_date: '', end_date: '', start_time: '', end_time: '', duration: '', days: '', doctor_id: '', timezone: UtilityService.currentTimezone()};
    $scope.weekDays = UtilityFactory.weekdays();
    $scope.scheduleForm = angular.copy($scope.schedulFormObj);
    $scope.scheduleDayArr = [];
    $scope.scheduleTitle = 'ADD_CUSTOM_SCHEDULE';
    $scope.clinicList = [];
    $scope.scheduleList = [];
    $scope.scheduleListCalendar = [];
    $scope.scheduleGroupId = false;
    $scope.events = [];
    $scope.eventClick = false;
    $scope.scheduleDay = [];
    $scope.scheduleEditForm = [];
    $scope.timezone = UtilityService.currentTimezone();
    $scope.currentDate = UtilityService.currentDate();
    $scope.dayOfDateRange = [];
    $scope.doctorLoader = false;

    $scope.fromDateOptions = {
      changeYear: true,
      changeMonth: true,
      yearRange: '1900:-0',
      //dateFormat: "dd-mm-yy",
      // maxDate: new Date(),
      showWeeks: false,
      minDate: new Date(),
      //initDate : moment('2000/01/01')
      //initDate : new Date('2000/01/01')
    };
    $scope.endDateOptions = {
      changeYear: true,
      changeMonth: true,
      yearRange: '1900:-0',
      //dateFormat: "dd-mm-yy",
      // maxDate: new Date(),
      showWeeks: false,
      // minDate: $scope.scheduleForm.start_date
      //initDate : moment('2000/01/01')
      //initDate : new Date('2000/01/01')
    };
    /**
     * Datepicker dependency validation
     */
    $scope.selectDate = function(idSelect) {
      if (idSelect === 'start') {
        $scope.endDateOptions.minDate = $scope.start_date;
      }
      if (idSelect === 'end') {
        $scope.fromDateOptions.maxDate = $scope.end_date;
      }

      if ($scope.start_date && $scope.end_date) {
        $scope.setDayOfDateRange()
      }

    };

    $scope.setDayOfDateRange = function() {
      var start = $scope.start_date;
      var end = $scope.end_date;
      $scope.dayOfDateRange = UtilityService.getDayBetweenDateRange(start, end);
    }




    /*if ($rootScope.userRole === 'doctor') {
      if ($rootScope.user.doctors[0].scheduler_controlled) {
        $state.go('doctor.todaySchedule');
      }
    }*/

    /*
     * Save Schedule  
     */
    $scope.saveSchedule = function() {
      if ($scope.form.$valid) {
        $scope.saveScheduleBtn = true;
        
        if ($rootScope.userRole == 'scheduler' || $rootScope.userRole === 'clinic_admin') {
          var doctor_id = $scope.selectedDoctor;
        }else{
          var doctor_id = $scope.user.doctors[0]['id'];
        }
        
        $scope.scheduleForm.doctor_id = doctor_id;
        $scope.scheduleForm.days = $scope.scheduleDayArr.toString();
        $scope.scheduleForm.start_date = UtilityService.dbDateFormate($scope.start_date);
        $scope.scheduleForm.end_date = UtilityService.dbDateFormate($scope.end_date);

        Service.httpPost('/doctor-schedule', $scope.scheduleForm, function(response) {
          if (response.success) {
            $scope.scheduleForm = angular.copy($scope.schedulFormObj);
            $scope.scheduleDayArr = [];
            $scope.schedule_day = '';
            $scope.start_date = '';
            $scope.end_date = '';
            $scope.resetValidation();
            // $scope.getClinics();
            $scope.getDoctorScheduleRangeDate();
            UtilityService.angularElementByClass("schedule-days").removeClass('active');
            UtilityService.angularElementByID("schdule-modal").modal('hide');
            UtilityService.showToast('success', Message.getSuccessMessage('create_schedule'));
          } else {
            UtilityService.showToast('error', (response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error'));
          }
          $scope.saveScheduleBtn = false;
        }, function(error) {
          $scope.saveScheduleBtn = false;
          UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        });
      }
    };

    $scope.refreshSelectPicker = function() {
      $timeout(function() {
        angular.element('.selectpicker').selectpicker();
        angular.element('.selectpicker').selectpicker('refresh');
      }, 1000);
    };

    /*
     * Reset Validation
     */
    $scope.resetValidation = function() {
      $scope.scheduleTitle = 'ADD_CUSTOM_SCHEDULE';
      $scope.scheduleForm = angular.copy($scope.schedulFormObj);
      $scope.start_date = '';
      $scope.end_date = '';
      $scope.scheduleDayArr = [];
      $scope.schedule_day = '';
      $scope.scheduleGroupId = false;
      $scope.endDateOptions.minDate = false;
      $scope.fromDateOptions.maxDate = false;      
      $scope.dayOfDateRange = [];
      if ($rootScope.userRole == 'scheduler' || $rootScope.userRole === 'clinic_admin') {
        $timeout(function() {
          $scope.scheduleForm.clinic_id = $scope.selectedClinic;
          $('.selectpicker').selectpicker('render');
          $scope.clinicSelectDisable = true;
        }, 1000);
        
      }
      
      UtilityService.angularElementByClass("schedule-days").removeClass('active');
      $scope.form.$setPristine();
      $scope.form.$setUntouched();
      
      
      
      
      
    };
    /*
     * 
     * Empty schedule form 
     */
    $scope.emptyForm = function() {
      $scope.scheduleForm = angular.copy($scope.schedulFormObj);
      $scope.clinicSelectDisable = false;
      $scope.resetValidation();
      // UtilityService.angularElementByClass("schedule-days").removeClass('active');
    };


    /*
     * Doctor clinics
     */
    $scope.getClinics = function() {
      //$scope.pageLoader = true;
      $scope.clinicListDiv = false;
      var doctor_id = '';
      
      if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
        doctor_id = $scope.selectedDoctor; 
      }
      
      Service.httpGet('/doctor/clinic-list', {"doctor_id":doctor_id}, function(response) {
        if (response.success) {
          $scope.clinicList = response.data;
          $scope.refreshSelectPicker();
        } else {
          UtilityService.showToast('error', Message.getErrorMessage('api_error'));
        }
        //$scope.pageLoader = false;
        $scope.clinicListDiv = true;

      }, function(error) {
        //$scope.pageLoader = false;
        $scope.clinicListDiv = true;
        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
      });
    };

    $scope.getStartTimeEndTime = function() {
      Service.httpGet('/doctor/start-end-time', {}, function(response) {
        if (response.success) {
          $scope.startTimes = response.data.start_time;//angular.copy(UtilityFactory.schedulStartTime());
          $scope.endTimes = response.data.end_time;//angular.copy(UtilityFactory.schedulEndTime());
        } else {
          UtilityService.showToast('error', Message.getErrorMessage('api_error'));
        }
      }, function(error) {
        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
      });
    };

    
    if ($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin') {
      
      // add shceduler clinic list or doctor list
    }else{
      $scope.getClinics();
    }
//        $scope.getStartTimeEndTime();

    /*
     * Select Week
     */
    $scope.selectDay = function(day) {
      var dayIndex = $scope.scheduleDayArr.indexOf(day);
      if (dayIndex !== -1) {
        $scope.scheduleDayArr.splice(dayIndex, 1);
      } else {
        $scope.scheduleDayArr.push(day);
      }
      UtilityService.angularElementByID("day_" + day).toggleClass('active');
      $scope.schedule_day = ($scope.scheduleDayArr.length) ? "day" : "";
    };


    /*
     * Check Clinic Shedule
     */
    /*$scope.checkClinicSchedule = function (clinicIndex, dayIndex) {
     var dayExist = '';
     if ($scope.clinicList[clinicIndex]) {
     dayExist = $scope.clinicList[clinicIndex]['active_days'].indexOf(dayIndex);
     if (dayExist !== -1) {
     return "active";
     }
     }
     };*/

    /*
     * Get Schedul by clinic
     */
    /*$scope.getScheduleByClinic = function (clinicIndex, dayIndex, clinic_id) {
     var isDay = checkDayIsActive(clinicIndex, dayIndex);
     
     if (isDay) {
     $scope.scheduleList[clinicIndex] = [];
     UtilityService.angularElementByID("schedule_list_loader_" + clinicIndex).show();
     UtilityService.angularElementByID("schedule_time_list_" + clinicIndex).hide();
     UtilityService.angularElementByID('no_record_fount_' + clinicIndex).hide();
     Service.httpGet('/doctor-schedule', {clinic_id: clinic_id, day: dayIndex.toString()}, function (response) {
     if (response.success && response.data.length) {
     $scope.scheduleList[clinicIndex] = [];
     $scope.scheduleDay[clinicIndex] = $scope.weekDays[dayIndex]['day_name'];
     response.data.forEach(function (timeSchedule) {
     $scope.scheduleList[clinicIndex].push({id: timeSchedule.id, doctor_id: timeSchedule.doctor_id,
     clinic_id: timeSchedule.clinic_id, start_time: timeSchedule.start_time,
     end_time: timeSchedule.end_time, duration: timeSchedule.duration,
     show_start_time: UtilityService.convert24To12(timeSchedule.start_time),
     show_end_time: UtilityService.convert24To12(timeSchedule.end_time), day: timeSchedule.day});
     });
     
     $timeout(function () {
     UtilityService.angularElementByClass('select-picker').selectpicker();
     }, 200);
     } else {
     UtilityService.angularElementByID('no_record_fount_' + clinicIndex).show();
     }
     UtilityService.angularElementByID("schedule_time_list_" + clinicIndex).show();
     UtilityService.angularElementByID("schedule_list_loader_" + clinicIndex).hide();
     UtilityService.angularElementByID("schedule_list_loader_" + clinicIndex).hide();
     }, function (error) {
     UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
     });
     }
     };*/

    /*function checkDayIsActive(clinicIndex, dayIndex) {
     var activeDay = '';
     if ($scope.clinicList[clinicIndex]) {
     activeDay = $scope.clinicList[clinicIndex]['active_days'].indexOf(dayIndex);
     if (activeDay !== -1) {
     UtilityService.angularElementByClass("schedule-day").removeClass("current");
     UtilityService.angularElementByID("day_" + clinicIndex + '_' + dayIndex).addClass("current");
     return true;
     }
     }
     return false;
     }*/




    /*
     * Edit schedule time
     */
    /*$scope.editSchedule = function (clinicIndex, sti) {
     UtilityService.angularElementByClass("schedule-view-" + clinicIndex + '-' + sti).hide();
     UtilityService.angularElementByClass("schedule-edit-" + clinicIndex + '-' + sti).show();
     };*/



    /*
     * Set Update Schedule label
     */
    /*$scope.setUpdatedValue = function (clinicIndex, sti) {
     if ($scope.scheduleEditForm[clinicIndex][sti]) {
     $scope.scheduleList[clinicIndex][sti]['duration'] = $scope.scheduleEditForm[clinicIndex][sti]['duration'];
     $scope.scheduleList[clinicIndex][sti]['show_start_time'] = UtilityService.convert24To12($scope.scheduleEditForm[clinicIndex][sti]['start_time']);
     $scope.scheduleList[clinicIndex][sti]['show_end_time'] = UtilityService.convert24To12($scope.scheduleEditForm[clinicIndex][sti]['end_time']);
     }
     };*/

    //-------------------------------------------------------------------------------------------------------// amir
    /*
     * Delete Schedule
     */
    $scope.deleteScheduleGroup = function(scheduleGroupId) {
      Service.bootboxConfirm('schedule_delete', function(response) {
        if (response) {
          Service.httpDelete('/doctor-schedule', scheduleGroupId, function(response) {
            if (response.success) {

              UtilityService.showToast('success', Message.getSuccessMessage('delete_schedule'));
              UtilityService.angularElementByID('schedule-show').modal('hide');
              $scope.getDoctorScheduleRangeDate();
            } else {
              UtilityService.showToast('error', Message.getErrorMessage('api_error'));
            }
          }, function(error) {
            UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
          });
        }

      });
    };

    /*
     * Update Shedule
     */
    $scope.updateScheduleGroup = function(scheduleGroupId) { 
      if ($scope.form.$valid && scheduleGroupId) {
        $scope.saveScheduleBtn = true;

        if ($rootScope.userRole == 'scheduler' || $rootScope.userRole === 'clinic_admin') {
          $scope.scheduleForm.doctor_id = $scope.selectedDoctor;
        }else{
          $scope.scheduleForm.doctor_id = $scope.user.doctors[0]['id'];
        }
        $scope.scheduleForm.days = $scope.scheduleDayArr.toString();
        $scope.scheduleForm.start_date = UtilityService.dbDateFormate($scope.start_date);
        $scope.scheduleForm.end_date = UtilityService.dbDateFormate($scope.end_date);
        
        Service.httpPut('/doctor-schedule', scheduleGroupId, $scope.scheduleForm, function(response) {
          if (response.success) {
            UtilityService.angularElementByID('schdule-modal').modal('hide');
            $scope.getDoctorScheduleRangeDate();

            UtilityService.showToast('success', Message.getSuccessMessage('update_schedule'));
          } else {
            if (response.errors.message) {
              UtilityService.showToast('error', response.errors.message);
            } else {
              UtilityService.showToast('error', (response.errors.length) ? response.errors[0]['message'] : Message.getErrorMessage('api_error'));
            }
          }
          $scope.saveScheduleBtn = false;
          $scope.clinicSelectDisable = false;
        }, function(error) {
          $scope.saveScheduleBtn = false;
          $scope.clinicSelectDisable = false;
          UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        });
      }
    };


    $scope.editScheduleGroup = function(schedule_group,doctor_id) {
      Service.httpGet('/doctor-schedule', {schedule_group: schedule_group,doctor_id : doctor_id?doctor_id:''}, function(response) {
        if (response.success && response.data.length) {
          $scope.clinicSelectDisable = true;
          $scope.resetValidation();
          $scope.scheduleTitle = 'EDIT_CUSTOM_SCHEDULE';

          $scope.start_date = UtilityService.convertDateToObject(response.data[0].start_date);
          $scope.end_date = UtilityService.convertDateToObject(response.data[0].end_date);

          $scope.dayOfDateRange = [0, 1, 2, 3, 4, 5, 6];

          $scope.scheduleForm.start_time = response.data[0].start_time;
          $scope.scheduleForm.end_time = response.data[0].end_time; 
          /**
           * $scope.endDateOptions.minDate set min date 
           */
          $scope.endDateOptions.minDate = response.data[0].start_date 
          
          $scope.scheduleForm.duration = response.data[0].duration;
          $scope.scheduleForm.clinic_id = response.data[0].clinic_id;

          $scope.scheduleGroupId = response.data[0].schedule_group;
          
          angular.forEach(response.data, function(obj) {
            $scope.selectDay(obj.day)
          });  
          UtilityService.angularElementByID('schedule-show').modal('hide');
          $timeout(function() {
            UtilityService.angularElementByID('schdule-modal').modal('show');
            UtilityService.angularElementByClass('select-picker').selectpicker();
            $scope.selectDate();
          }, 1000);


        } else {
          UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
        }
      }, function(error) {
        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
      });
    }

    $scope.getDoctorScheduleRangeDate = function() {
      //$scope.pageLoader = true;
      $scope.calendarLoder= true;
      var dateObj = ($scope.calendarDate) ? $scope.calendarDate : UtilityService.startAndEndDateOfMonth();
      var clinic_id='';
       if ($rootScope.userRole == 'scheduler' || $rootScope.userRole === 'clinic_admin') {
         var doctor_id = $scope.selectedDoctor;
         clinic_id=$scope.selectedClinic;
       }else{
         var doctor_id = $scope.user.doctors[0]['id'];
       }
      
      var requestParam = {
        'start_date': dateObj.start,
        'end_date': dateObj.end,
        'doctor_id': doctor_id,
        'timezone': UtilityService.currentTimezone(),
        'clinic_id':clinic_id
      };

      Service.httpGet('/doctor-schedule/get-doctor-schedule-range-date', requestParam, function(response) {
        if (response.success) {
          $scope.scheduleListCalendar = response.data;
          $scope.eventSources[2] = [];
          angular.element('.fc-today[data-date="' + $scope.currentDate + '"]').addClass('currentdate');
          angular.element('.cell-bg').removeClass('cell-bg');
          angular.forEach($scope.scheduleListCalendar, function(schedule, index) {
            var schedule_count = 0;
            angular.forEach(schedule, function(val, key) {
              schedule_count = schedule_count + val.length;
            })

            if (schedule_count > 0) {
              angular.element('.fc-day[data-date="' + index + '"]').addClass('cell-bg');
              angular.element('.fc-day[data-date="' + index + '"]').addClass('cell-bg');
              angular.element('.fc-day-top[data-date="' + index + '"]').addClass('cell-bg');
              angular.element('.fc-day-top[data-date="' + index + '"]').addClass('cell-bg');

              $scope.eventSources[2].push({title: schedule_count +' '+$filter('translate')('SCHEDULE'), start: index, schedule: schedule})
            }

            if (index === $scope.currentDate) {
              angular.element('.fc-today[data-date="' + $scope.currentDate + '"]').removeClass('currentdate');
            }

          });
        } else {
          UtilityService.showToast('error', Message.getErrorMessage('api_error'));
        }
//        $scope.pageLoader = false;
        $scope.calendarLoder = false;

      }, function(error) {
//        $scope.pageLoader = false;
        $scope.calendarLoder = false;
        UtilityService.showToast('error', Message.getErrorMessage('something_went_to_wrong'));
      });
    };

    if ($rootScope.userRole != 'scheduler' && $rootScope.userRole != 'clinic_admin') {
         $scope.getDoctorScheduleRangeDate();
    }

    $scope.showScheduleDetails = function(selectedDate) {
      $scope.dateScheduleList = selectedDate.schedule;
      UtilityService.angularElementByID('schedule-show').modal('show');
      angular.element(window).resize(function() {
        var modalheader = angular.element('.schedule-show-popup .modal-header').outerHeight(true) + 150;
        var window_height = angular.element(window).height();
        angular.element(".schedule-show-popup .modal-body").css('max-height', window_height - modalheader);
      }).resize();
      angular.element(".schedule-show-popup .modal-body").mCustomScrollbar({
        theme: "minimal-dark",
        axis: "y",
        autohide: "false"
      });

    }

    /* calendar config object */
    $scope.uiConfig = {
      calendar: {
        height: 'auto',
        editable: false,
        schedulerLicenseKey: 'GPL-My-Project-Is-Open-Source',
        header: {
          left: 'title',
          center: '',
          right: 'prev,next'
        },
        eventClick: $scope.showScheduleDetails,
        eventDrop: $scope.alertOnDrop,
        eventResize: $scope.alertOnResize
      }
    };

    $scope.changeCalendarLocale = function (lang){

        var langCalendar = calendarLocale.find(function(obj){
            return obj.abbreviation == lang
        });
        if(langCalendar){
            $scope.uiConfig.calendar.dayNames = langCalendar.weekdays;
            $scope.uiConfig.calendar.dayNamesShort = langCalendar.weekdaysShort;
            $scope.uiConfig.calendar.monthNames = langCalendar.months;
            $scope.uiConfig.calendar.monthNamesShort = langCalendar.monthsShort;
        }
    }
    $scope.changeCalendarLocale($rootScope.selectedLanguage);
    $scope.$on("callChangeCalendarLocale", function (event, data) {
        console.log(data)
        $scope.changeCalendarLocale(data.lang)
    });

    $scope.calEventsExt = {
      color: '#f00',
      textColor: 'yellow'
              //events: []
    };
    $scope.eventsF = function(start, end, timezone, callback) {
      var s = new Date(start).getTime() / 1000;
      var e = new Date(end).getTime() / 1000;
      var m = new Date(start).getMonth();
      //var events = [];
      if ($scope.eventClick) {
        var moment = uiCalendarConfig.calendars.myCalendar.fullCalendar('getDate')
        var calDate = moment._d.getUTCFullYear()+"-"+(moment._d.getUTCMonth()+1)+"-"+moment._d.getUTCDate();
        $scope.getCurrentMonth(calDate);
      }
      callback($scope.events);
      $scope.eventClick = true;
    };

    $scope.eventSources = [$scope.calEventsExt, $scope.eventsF, []];

    $scope.getCurrentMonth = function(date) {
      var dateObj = UtilityService.startAndEndDateOfMonth(date);
      $scope.calendarDate = dateObj;
      $scope.getDoctorScheduleRangeDate();
    };

    $scope.alertEventOnClick = function(date, jsEvent, view) {
      //var selectedDate = UtilityService.dbDateFormate(date.start.toDate());
      var selectedDate = date.start.toDate().toISOString().slice(0, 10);
      $scope.showScheduleDetails(selectedDate);
    };

    $scope.convert24To12 = function(time) {
      return UtilityService.convert24To12(time);
    }


    /**
     * @var 
     */
    $scope.schClinic = {};
    $scope.schClinicPage = 1;
    $scope.totalSchClinicPage = 0;
    $scope.loadingSchClinic = false;

    /**
     * @descA get scheduler clinics
     * first clinic will be selected 
     */
    $scope.getSchedulerClinics = function ($select, $event, open, page_size ,callback) {
      if(open){
          if($select){
            $scope.enableSelectLoader($select);
          }
          var searchKeyword = '';
          if (!$event) {
              $scope.schClinicPage = 1;
              $scope.schedulerClinics = [];
          } else {
              $event.stopPropagation();
              $event.preventDefault();
              $scope.schClinicPage++;
          }
          if ($select) {
              searchKeyword = $select.search;
          }
          var param =
                  {
                      page: $scope.schClinicPage,
                      page_size: page_size || 30,
                      search: searchKeyword,
                      is_favorite: true
                  }
          $scope.loadingSchClinic = true;
          $timeout(function() {
            Service.httpGet('/clinic-admin/get-sch-clinic-list', param, function (response) {
                if($select){
                    
                  $scope.disableSelectLoader($select);
                }
                if (response.success) {
                    if (response.data.items.length > 0) {
                        $scope.schedulerClinics = $scope.schedulerClinics.concat(response.data.items);
                        $scope.totalSchClinicPage = response.data._meta.pageCount;
                    }

                    if(callback){
                        callback();
                    }

                } else {
                    UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                }
                $scope.loadingSchClinic = false;
            }, function (error) {
                if($select){
                  $scope.disableSelectLoader($select);
                }
                UtilityService.showToast('error', error);
            });
          }, 10);
          
      }
    }

    $scope.onSchClinicSelect = function (obj,model){
        $scope.selectedClinic = obj.id;
        $scope.callGetSchedulerClinicsDoctor();
    }
      
    if($rootScope.userRole === 'scheduler' || $rootScope.userRole === 'clinic_admin'){
        $scope.getSchedulerClinics(false,false,true,false,function (){
            if ($scope.schedulerClinics.length > 0) {
                $scope.schClinic.selected = $scope.schedulerClinics[0];
                $scope.selectedClinic = $scope.schedulerClinics[0].id;
                $scope.callGetSchedulerClinicsDoctor();
            }
        });
    }

    $scope.callGetSchedulerClinicsDoctor = function(){
        $scope.getSchedulerClinicsDoctor(false, false, true, function(){
          if($scope.schedulerDoctor.length>0){
              $scope.schClinicDoctor.selected = $scope.schedulerDoctor[0];
              $scope.selectedDoctor = $scope.schedulerDoctor[0].id;
              $scope.getClinics();
              $scope.getDoctorScheduleRangeDate();
              //$scope.getDoctorSchedule();
          }
      });
    }
      /**
       * @var 
       */
      $scope.schClinicDoctor = {};
      $scope.doctorPage = 1;
      $scope.totalDoctorPage = 0;
      $scope.loadingDoctor = false;
      $scope.schedulerDoctor = [];
      /**
       * @desc get doctor's list 
       * for add appointment form
       */
      $scope.getSchedulerClinicsDoctor = function ($select, $event, open ,callback) {
          var clinic_id = $scope.selectedClinic;

          if(clinic_id && open){
              if($select){
                $scope.enableSelectLoader($select);
              }
              var searchKeyword = '';
              if (!$event) {
                  $scope.doctorPage = 1;
                  $scope.schedulerDoctor = [];

              } else {
                  $event.stopPropagation();
                  $event.preventDefault();
                  $scope.doctorPage++;
              }

              if ($select) {
                  searchKeyword = $select.search;
              }

              var param =
                      {
                          page: $scope.doctorPage,
                          page_size: 30,
                          clinic_id: clinic_id,
                          search: searchKeyword,
                          expand: 'user'
                      }
              $scope.loadingDoctor = true;
              $timeout(function() {
                Service.httpGet('/doctor', param, function (response) {
                    if($select){
                      $scope.disableSelectLoader($select)
                    }
                    if (response.success) {
                        if (response.data.items.length > 0) {
                            $scope.schedulerDoctor = $scope.schedulerDoctor.concat(response.data.items);
                            $scope.totalDoctorPage = response.data._meta.pageCount;
                        }

                        if(callback){
                            callback();
                        }

                    } else {
                        UtilityService.showToast('error', Message.getErrorMessage('api_error'));
                    }
                    $scope.loadingDoctor = false;
                }, function (error) {
                    if($select){
                      $scope.disableSelectLoader($select)
                    }
                    UtilityService.showToast('error', error);
                });
              }, 10);
              
          }
      };

      $scope.onDoctorSelect = function(obj, model){
          $scope.selectedDoctor = obj.id;
          $scope.getClinics();
          $scope.getDoctorScheduleRangeDate();
      }

      
      $scope.calendarUpdatebyDoctor = function(){
        $scope.getClinics();
        $scope.getDoctorScheduleRangeDate();
        
      }

      /**
         * Enable Ui-select loader
         */
        $scope.enableSelectLoader = function ($select) {
            $select.spinnerEnabled = true;
            $select.refreshing = true;
        };
        /**
         * Disable ui-select loader
         */
        $scope.disableSelectLoader = function ($select) {
            $select.spinnerEnabled = false;
        };
        
  
    
    // $rootScope.me();
        
  }
  angular.module('careclixApp.Doctor').controller('DoctorScheduleController', ['$scope', '$rootScope', '$state', '$timeout', 'Service', 'UtilityService', 'UtilityFactory','uiCalendarConfig','$filter', DoctorScheduleController]);
}());