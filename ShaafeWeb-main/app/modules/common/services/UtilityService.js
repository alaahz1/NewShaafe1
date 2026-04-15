(function () {
    'use strict';

    function UtilityService($localStorage, $filter, $state) {

        this.setLocalStorage = function (index, data) {
            $localStorage[index] = data;
        };

        /* Get Local Storage */
        this.getLocalStorage = function (index) {
            if ($localStorage[index]) {
                return $localStorage[index];
            } else {
                return false;
            }
        };

        /* Remove Local Storage */
        this.removeLocalStorage = function (index) {
            delete $localStorage[index];
        };


        this.checkRole = function (data) {
            var userInfo = $localStorage['userInfo'];

            if (userInfo)
            {
                if (Array.isArray(data))
                {
                    if (data.indexOf(userInfo.user_role) != -1)
                        return true;
                    else
                        return false;
                }
                else
                {
                    if (userInfo.user_role === data)
                        return true;
                    else
                        return false;
                }
            }
            else
                return true;
        };


        /* Check User Login */
        this.checkUserLogin = function() {

            // Removes all local storage
            if (this.getLocalStorage('userInfo')) {

                return true;
            } else {
                return false;
            }
        };

        /* Get Login User Access Token*/
        this.getUserAccessToken = function () {
            var userInfo = false;
            if (this.getLocalStorage('userInfo')) {
                userInfo = this.getLocalStorage('userInfo');

                if (userInfo['user_device']['access_token']) {
                    return userInfo['user_device']['access_token'];
                } else {
                    return false;
                }
            } else {
                return false;
            }
        };

        /* Get Login User Role */
        this.getUserRole = function () {
            var userInfo = false;
            if (this.getLocalStorage('userInfo')) {
                userInfo = this.getLocalStorage('userInfo');

                if (userInfo['user_role']) {
                    return userInfo['user_role'];
                } else {
                    return false;
                }
            } else {
                return false;
            }
        };

        /* Default previleges */
        this.defaultPrevileges = function () {
            return [8];
        };
        /* Remove Toastr  */
        this.removeToast = function () {
            toastr.remove();
        };

        /* service to set toaster */
        this.showToast = function (type, message) {
            //this.removeToast();
            toastr.clear();
            toastr.options = {
                "closeButton": true,
                "positionClass": "toast-top-right",
                "preventDuplicates": true,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "8000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
            //toastr.remove();
            toastr[type](message);

        };

        this.pagination = function (data) {
            return {totalItems: data.totalCount, pageCount: data.pageCount, numPerPage: data.perPage, maxSize: 5};
        };
        this.calculateAge = function (date) {
          if(date == null || date == undefined){
              return 0;
            }
            var now = new Date();
            var past = new Date(date);
            var nowYear = now.getFullYear();
            var pastYear = past.getFullYear();
            var age = nowYear - pastYear;
            
            var nowMonth = now.getMonth();
            var pastMonth = past.getMonth();
            if(pastMonth > nowMonth){ // (7>5)
              age = age - 1;
            }
            if(pastMonth == nowMonth){
              var nowDate = now.getDate();
              var pastDate = past.getDate();
              if(pastDate > nowDate){ //(27>5)
                age = age - 1;
              }
            }
            return age;
        };
        
        this.deleteObjectKey = function (obj, keyArr) {
            for (var i = 0; i < keyArr.length; i++) {
                if (obj.hasOwnProperty(keyArr[i])) {
                    delete obj[keyArr[i]];
                }
            }
            return obj;
        };
        this.dbDateFormate = function (date) {
            return $filter('date')(date, "yyyy-MM-dd");
        };

        this.changeDateToDBFormat = function (date) {
            if (date) {
                var mmddyy = moment(date).format('YYYY-MM-DD');
            } else {
                var mmddyy = moment().format('YYYY-MM-DD');
            }
            return mmddyy;
        }
        this.convertDateToObject = function (date) {
            var dateStr = moment(date).format('YYYY-MM-DD HH:mm:ss');
            var a = dateStr.split(" ");
            var d = a[0].split("-");
            var t = a[1].split(":");
            var date = new Date(d[0], (d[1] - 1), d[2], t[0], t[1], t[2]);
            return date; 

        };

        this.currentDate = function () {
            var date = moment().format('YYYY-MM-DD');
            return date;
        };
        this.changeDateToFormate = function (date) {
            if (date) {
                var mmddyy = moment(date).format('MM/DD/YYYY');
            } else {
                var mmddyy = moment().format('MM/DD/YYYY');
            }
            return mmddyy;
        }

        this.changeDateToFormate2 = function (date) {
            var stillUtc = moment.utc(date).toDate();
            var d = moment(stillUtc).local().format('YYYY-MM-DD');
            return d;
        }

        this.changeDateToFormate3 = function (date) {
            var stillUtc = moment.utc(date).toDate();
            var d = moment(stillUtc).local().format('MMMM DD, YYYY');
            return d;
        }

        this.currentDateTime = function () {
            var date = moment().format('YYYY-MM-DD HH:mm:ss');
            return date;
        };

        this.addOrSubtractDayInDate = function (date, day, isDate) {
            if (isDate === 'add') {
                date = moment(date).add(day, 'days').toDate();
            }
            if (isDate === 'minus') {
                date = moment(date).subtract(day, 'days').toDate();
            }
            return date;
        };
        this.changeDateFormate = function (date) {
            date = moment().format('YYYY-MM-DD');
            return date;
        };
        this.currentDateObject = function () {
            var dateObject = moment().toDate();
            return dateObject;
        };
        
        this.getMonthYear = function (monthYear, isCalendar) {
            var month_year
                    , month
                    , year
                    , dates = []
                    , currentYear = moment().format('YYYY')
                    , currentMonth = parseInt(moment().format('M'));

            if (!monthYear) {
                month_year = moment().format('MMMM YYYY');
                dates = this.getDaysArray(currentYear, currentMonth);
                month = currentMonth;
            } else {
                var monthYearString = monthYear.split(' ');
                year = monthYearString[1];
                month = parseInt(moment().month(monthYearString[0]).format("M"));
                if (isCalendar == 'next') {
                    month_year = moment().set({'year': year, 'month': month, 'date': 1}).format('MMMM YYYY');
                    if(month === 12){
                       month=1; 
                       year=parseInt(year)+1;
                    }else{
                       month=parseInt(month)+1;
                    }
                    dates = this.getDaysArray(year, month);
                }
                if (isCalendar == 'previous') {
                    var selectedMonth = (month === 0) ? 12 : month - 2;
                    month_year = moment().set({'year': year, 'month': selectedMonth, 'date': 1}).format('MMMM YYYY');
                    if(month === 0 || month === 1){
                        month = 12;
                        year=parseInt(year)-1;
                    }else{
                        month = parseInt(month) - 1;
                    }
                    dates = this.getDaysArray(year, month);
                }
                
            }
            return {monthYear: month_year, isCurrentMonth: ((month === currentMonth) ? true : false), dates: dates};
        };

        this.getDaysArray = function (year, month) {
            var names = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            var momentObj = moment();
            var currentYear = momentObj.format('YYYY');
            var currentMonth = parseInt(momentObj.format('M'));
            var currentDate = parseInt(momentObj.format('D'));
            var date = momentObj.set({'year': year, 'month': month - 1, 'date': 1}).toDate();
            var result = [];
            var isDisable = false;
            while (date.getMonth() == month - 1) {
                isDisable = false;
                var monthDate = date.getDate() + 1;
                if (currentYear === year && month === currentMonth && currentDate >= monthDate) {
                    isDisable = true;
                }
                result.push({date: date.getDate(), day: names[date.getDay()], isCurrentDate: ((currentDate === date.getDate() && currentYear === year) ? true : false), isDisable: isDisable});
                date.setDate(monthDate);
            }
            return result;
        };


        this.activeTab = function (tab) {
            var statesArr = {'clinic': ["admin.clinicList", "admin.createClinic", "admin.updateClinic", "admin.clinicProfile", "clinic.allUsers", "clinic.encountersDoctor", "clinic.encountersPatient"],
                'doctor': ["admin.doctorList", "admin.createDoctorProfile", "admin.updateDoctorProfile", "admin.doctorProfile", "clinic.doctorList", "clinic.doctorProfile", "clinic.updateDoctorProfile"],
                'patient': ["admin.patientList", "admin.createPatientProfile", "admin.patientProfile", "admin.updatePatientProfile", "clinic.patientList", "clinic.patientProfile", "clinic.updatePatientProfile"],
                'book-an-appointment': ["patient.doctorListing", "patient.doctor"],
                'discharge_summary': ["admin.dischargeSummary", "clinic.dischargeSummary"], 'survay': ["admin.surveylist", "admin.addsurvey", "admin.viewsurvey", "admin.updatesurvey"],
                'report': ["admin.allUsers", "admin.encountersDoctor", "admin.encountersPatient"]};

            var checkState = statesArr[tab].indexOf($state.current.name);
            if (checkState !== -1) {
                return 'active';
            } else {
                return "";
            }
        };

        this.defaultCountryAndState = function () {
            return {'country_id': 223, 'state_id': ''};
        };
        this.angularElementByID = function (id) {
            return angular.element("#" + id);
        };
        this.angularElementByClass = function (cls) {
            return angular.element("." + cls);
        };

        this.convert24To12 = function (timeString) {
            var H = +timeString.substr(0, 2);
            var h = H % 12 || 12;
            var ampm = H < 12 ? " AM" : " PM";
            timeString = h + timeString.substr(2, 3) + ampm;
            return timeString;
        };

        this.filterData = function (data, key, keyword) {
            var arrayData = data.filter(function (object) {
                return object[key] == keyword;
            }); 
            return arrayData;
        };
        
        this.filterDataStartAndEndtime = function (data, key, keyword) {
            var arrayData = data.filter(function (object) {
                if(object['start_time'] <= keyword && object['end_time'] > keyword){
                  return true;
                }else{
                  return false;
                }
            });
            return arrayData;
        };
        
        this.checkAppointmentTime = function (data) {
            var fromTime = moment().format('YYYY-MM-DD HH:mm:ss');
            var toTime = moment().add(10, 'minutes').format('YYYY-MM-DD HH:mm:ss');
            var arrayData = data.filter(function (object) {
                return object['start_time'] >= fromTime && object['start_time'] <= toTime;
            });
            return arrayData;
        };
        this.addMinuteInTime = function (time, minute) {
            var time = time.split(":");
            var timeObject = moment()
                    .set({hour: parseInt(time[0], 10), minute: parseInt(time[1], 10), second: parseInt(0, 10)})
                    .add(minute, 'minutes')
                    .format("HH:mm:ss");
            return timeObject;
        };

        this.convertTimeSlote = function (time, minutes) {
            var date = new Date(new Date('01/01/2015 ' + time).getTime() + minutes * 60000);
            var tempTime = ((date.getHours().toString().length == 1) ? '0' + date.getHours() : date.getHours()) + ':' +
                    ((date.getMinutes().toString().length == 1) ? '0' + date.getMinutes() : date.getMinutes()) + ':' +
                    ((date.getSeconds().toString().length == 1) ? '0' + date.getSeconds() : date.getSeconds());
            return tempTime;
        };
        
        this.convertTimeSloteWithDate = function (time, minutes) {
            var date = new Date(new Date(time).getTime() + minutes * 60000);
            return date;
        };

        this.showAppointmentDateTime = function (dateTime) {
            var fortnightAway = moment(dateTime).toDate(),
                    date = fortnightAway.getDate(),
                    month = "January,February,March,April,May,June,July,August,September,October,November,December"
                    .split(",")[fortnightAway.getMonth()];
            var dateTimeArr = dateTime.split(" ");
            function nth(d) {
                if (d > 3 && d < 21)
                    return 'th'; // thanks kennebec
                switch (d % 10) {
                    case 1:
                        return "st";
                    case 2:
                        return "nd";
                    case 3:
                        return "rd";
                    default:
                        return "th";
                }
            }
            return date + nth(date) + " " + month + " " + fortnightAway.getFullYear() + ' at ' + this.convert24To12(dateTimeArr[1]);
        };

        this.startAndEndDateOfMonth = function (selecttedDate) {
            if (selecttedDate) {
                var date = new Date(selecttedDate);
            } else {
                var date = new Date();
            }
            var firstDay = new Date(date.getFullYear(), date.getMonth(), 1);
            var lastDay = new Date(date.getFullYear(), date.getMonth() + 1, 0);
            return {start: moment(firstDay).format('YYYY-MM-DD'), end: moment(lastDay).format('YYYY-MM-DD')};
        };
        this.formateTime = function (time) {
            return moment(time).format('LT');
        };
        this.viewAppointmentCurrentDate = function (language) {
//            return moment().format('MMMM DD, YYYY'); // Formate  October 05, 2016
            var date = moment().format('YYYY-MM-DD');  
            // moment.locale(language);
            moment.locale('en');
            var formatedDate = moment(date).format('LL');
            moment.locale('en');
            return formatedDate;
        };
        this.currentTimezone = function () {
            var timezone = moment.tz.guess();
            return timezone;
        };

        /**
         * filter unique value of array
         */
        this.uniqueArray = function (arr) {
            return arr.filter(function(elem, index, self) {
                return index == self.indexOf(elem);
            });
        };
        
        /**
         * get day [0,1,2,3....] between date range
         */
        this.getDayBetweenDateRange = function (start, end){
            var s = new Date(start);
            var e = new Date(end);
            var daysOfDateRange = [];
            for ( ; s <= e; s.setDate(s.getDate() + 1) ) {
                daysOfDateRange.push(new Date(s).getDay());
            }
            daysOfDateRange = this.uniqueArray(daysOfDateRange);
            return daysOfDateRange;
            
        };      
        
        this.getPhoneNumber = function(phone_number,country_code,old_country_code){
           if(country_code.charAt(0) == '+'){
             var phone_number =  phone_number.replace('+'+country_code,'');
           }else{
             var phone_number =  phone_number.replace(country_code,'');
           }        
          
          var number =  phone_number.replace('+','');
          if(old_country_code != undefined){
            number = number.replace('+'+old_country_code,'');
          }
          return number;
        }
        
        this.currentDateObjectMinusHours = function (hours) {
            var dateObject = moment().subtract(hours, 'hours').toDate();
            return dateObject;
        };
        /**
         * @descH fun() will use for convert the utc datetime to current timezone  
         * @param {date} datetime
         * @returns the time in 12 hrs format
         */
        this.DatetimeToCurrentTimezone = function (date) {
            var stillUtc = moment.utc(date).toDate();
            var datetime = moment(stillUtc).local().format('hh:mm A');
            return datetime;
        };

        /**
         * @descA this function is used to initialize room count according to its id
         * @param (data)array
         * @return object   
         */
        this.initializeRoomCount = function(data){
            var obj = {};
            if(data.constructor === Array){
                for(var room in data){
                    obj['room_'+data[room].id] = data[room].count;
                }
            }
            return obj;
        };

        /**
         * @descA this function is used to calculate room count which has unread messages
         * @param (data)array
         * @return integer|   
         */
        this.calculateUreadMsgRoomCount = function(data){
            if(data.constructor === Object){
                var roomMsgCount = 0;
                for(var room in data){
                    if ( +data[room] > 0) {
                        roomMsgCount++;
                    }
                }
                return roomMsgCount; 
            }
            return 0;
        };

        this.filterMessage = function(str){
            return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        };

        this.setCookie = function (name,value){
            document.cookie = name + "=" + value +";path=/";
        };

        this.deleteCookie = function (name){
            document.cookie = name + "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;";
        };

        this.getCookie = function (name){
            var reg = '(?:(?:^|.*;\\s*)' + name + '\\s*\\=\\s*([^;]*).*$)|^.*$';
            return document.cookie.replace(new RegExp(reg), "$1");

        };
        
        this.changeDateInLocale = function(date,language){
            // moment.locale(language);
            moment.locale('en');
            var formatedDate = moment(date).format('LLL');
            moment.locale('en');
            return formatedDate;
        }
        
        this.currentUtcTime = function(){
            return moment.utc().format('YYYY-MM-DD HH:mm:ss');
        }
      
    }
    angular.module('careclixApp').service('UtilityService', ['$localStorage', '$filter', '$state', UtilityService]);
})();

