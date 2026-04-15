!(function () {
    'use strict';
    angular.module('careclixApp').factory('UtilityFactory', function () {
        return {
            doctorPrivileges: function () {
                return ['Careclix exam', 'Careclix Home', 'Stethoscope', 'Radiology', 'Peripheral devices', 'Pharmacy', 'Discharge', 'EMR'];
            },
            patientPrivileges: function () {
                return ['Careclix exam', 'Careclix Home', 'Stethoscope', 'Radiology', 'Peripheral devices', 'Questionnaire'];
            },
            degries: function () {
                return [{id: "MD", label: "M.D."},
                    {id: "DO", label: "D.O."},
                    {id: "NP", label: "N.P."},
                    {id: "PA", label: "P.A."},
                    {id: "LCSW", label: "L.C.S.W"},
                    {id: "LCP", label: "L.C.P"},
                    {id: "PHD", label: "P.H.D"},
                    {id: "OMD", label: "O.M.D"},
                    {id: "DPT", label: "D.P.T."},
                    {id: "PT", label: "P.T."},
                    {id: "DVM", label: "D.V.M."},
                    {id: "VMD", label: "V.M.D."},                    
                    {id: "DPM", label: "D.P.M."},                    
                    {id: "DC", label: "D.C."}, 
                    {id: "MBBS", label: "MBBS"}, 
                    {id: "MS (O&B)", label: "M.S. (O&B)"}, 
                    {id: "MS (General Surgery)", label: "M.S. (General Surgery)"}, 
                    {id: "DNB", label: "D.N.B."}, 
                    {id: "DNB (General Surgery)", label: "D.N.B. (General Surgery)"}, 
                    {id: "FNB", label: "F.N.B."}, 
                    {id: "MEM", label: "M.E.M."},                    
                    {id: "RN", label: "R.N."},                    
                    {id: "RT", label: "R.T."}                    
                ];
            },
            showPagination: function () {
                return [{id: "10", label: "10"},
                    {id: "20", label: "20"},
                    {id: "30", label: "30"}];

            },
            scheduleDuration: function () {
                return [{id: "5", label: "5"},
                    {id: "15", label: "15"},
                    {id: "30", label: "30"},
                    {id: "45", label: "45"},
                    {id: "60", label: "60"}];

            },
            schedulStartTime: function () {
                return [{id: "00:00:00", label: "12:00 AM"},  {id: "00:15:00", label: "12:15 AM"},  {id: "00:30:00", label: "12:30 AM"},  {id: "00:45:00", label: "12:45 AM"},
                        {id: "01:00:00", label: "01:00 AM"},  {id: "01:15:00", label: "01:15 AM"},  {id: "01:30:00", label: "01:30 AM"},  {id: "01:45:00", label: "01:45 AM"},
                        {id: "02:00:00", label: "02:00 AM"},  {id: "02:15:00", label: "02:15 AM"},  {id: "02:30:00", label: "02:30 AM"},  {id: "02:45:00", label: "02:45 AM"},
                        {id: "03:00:00", label: "03:00 AM"},  {id: "03:15:00", label: "03:15 AM"},  {id: "03:30:00", label: "03:30 AM"},  {id: "03:45:00", label: "03:45 AM"},
                        {id: "04:00:00", label: "04:00 AM"},  {id: "04:15:00", label: "04:15 AM"},  {id: "04:30:00", label: "04:30 AM"},  {id: "04:45:00", label: "04:45 AM"},
                        {id: "05:00:00", label: "05:00 AM"},  {id: "05:15:00", label: "05:15 AM"},  {id: "05:30:00", label: "05:30 AM"},  {id: "05:45:00", label: "05:45 AM"},
                        {id: "06:00:00", label: "06:00 AM"},  {id: "06:15:00", label: "06:15 AM"},  {id: "06:30:00", label: "06:30 AM"},  {id: "06:45:00", label: "06:45 AM"},
                        {id: "07:00:00", label: "07:00 AM"},  {id: "07:15:00", label: "07:15 AM"},  {id: "07:30:00", label: "07:30 AM"},  {id: "07:45:00", label: "07:45 AM"},
                        {id: "08:00:00", label: "08:00 AM"},  {id: "08:15:00", label: "08:15 AM"},  {id: "08:30:00", label: "08:30 AM"},  {id: "08:45:00", label: "08:45 AM"},
                        {id: "09:00:00", label: "09:00 AM"},  {id: "09:15:00", label: "09:15 AM"},  {id: "09:30:00", label: "09:30 AM"},  {id: "09:45:00", label: "09:45 AM"},
                        {id: "10:00:00", label: "10:00 AM"},  {id: "10:15:00", label: "10:15 AM"},  {id: "10:30:00", label: "10:30 AM"},  {id: "10:45:00", label: "10:45 AM"},
                        {id: "11:00:00", label: "11:00 AM"},  {id: "11:15:00", label: "11:15 AM"},  {id: "11:30:00", label: "11:30 AM"},  {id: "11:45:00", label: "11:45 AM"},
                        {id: "12:00:00", label: "12:00 PM"},  {id: "12:15:00", label: "12:15 PM"},  {id: "12:30:00", label: "12:30 PM"},  {id: "12:45:00", label: "12:45 PM"},
                        {id: "13:00:00", label: "01:00 PM"},  {id: "13:15:00", label: "01:15 PM"},  {id: "13:30:00", label: "01:30 PM"},  {id: "13:45:00", label: "01:45 PM"},
                        {id: "14:00:00", label: "02:00 PM"},  {id: "14:15:00", label: "02:15 PM"},  {id: "14:30:00", label: "02:30 PM"},  {id: "14:45:00", label: "02:45 PM"},
                        {id: "15:00:00", label: "03:00 PM"},  {id: "15:15:00", label: "03:15 PM"},  {id: "15:30:00", label: "03:30 PM"},  {id: "15:45:00", label: "03:45 PM"},
                        {id: "16:00:00", label: "04:00 PM"},  {id: "16:15:00", label: "04:15 PM"},  {id: "16:30:00", label: "04:30 PM"},  {id: "16:45:00", label: "04:45 PM"},
                        {id: "17:00:00", label: "05:00 PM"},  {id: "17:15:00", label: "05:15 PM"},  {id: "17:30:00", label: "05:30 PM"},  {id: "17:45:00", label: "05:45 PM"},
                        {id: "18:00:00", label: "06:00 PM"},  {id: "18:15:00", label: "06:15 PM"},  {id: "18:30:00", label: "06:30 PM"},  {id: "18:45:00", label: "06:45 PM"},
                        {id: "19:00:00", label: "07:00 PM"},  {id: "19:15:00", label: "07:15 PM"},  {id: "19:30:00", label: "07:30 PM"},  {id: "19:45:00", label: "07:45 PM"},
                        {id: "20:00:00", label: "08:00 PM"},  {id: "20:15:00", label: "08:15 PM"},  {id: "20:30:00", label: "08:30 PM"},  {id: "20:45:00", label: "08:45 PM"},
                        {id: "21:00:00", label: "09:00 PM"},  {id: "21:15:00", label: "09:15 PM"},  {id: "21:30:00", label: "09:30 PM"},  {id: "21:45:00", label: "09:45 PM"},
                        {id: "22:00:00", label: "10:00 PM"},  {id: "22:15:00", label: "10:15 PM"},  {id: "22:30:00", label: "10:30 PM"},  {id: "22:45:00", label: "10:45 PM"},
                        {id: "23:00:00", label: "11:00 PM"},  {id: "23:15:00", label: "11:15 PM"},  {id: "23:30:00", label: "11:30 PM"},  {id: "23:45:00", label: "11:45 PM"}];
                
            },
            schedulEndTime: function () {
                        return [{id: "00:15:00", label: "12:15 AM"},  {id: "00:30:00", label: "12:30 AM"},  {id: "00:45:00", label: "12:45 AM"},
                                {id: "01:00:00", label: "01:00 AM"},  {id: "01:15:00", label: "01:15 AM"},  {id: "01:30:00", label: "01:30 AM"},  {id: "01:45:00", label: "01:45 AM"},
                                {id: "02:00:00", label: "02:00 AM"},  {id: "02:15:00", label: "02:15 AM"},  {id: "02:30:00", label: "02:30 AM"},  {id: "02:45:00", label: "02:45 AM"},
                                {id: "03:00:00", label: "03:00 AM"},  {id: "03:15:00", label: "03:15 AM"},  {id: "03:30:00", label: "03:30 AM"},  {id: "03:45:00", label: "03:45 AM"},
                                {id: "04:00:00", label: "04:00 AM"},  {id: "04:15:00", label: "04:15 AM"},  {id: "04:30:00", label: "04:30 AM"},  {id: "04:45:00", label: "04:45 AM"},
                                {id: "05:00:00", label: "05:00 AM"},  {id: "05:15:00", label: "05:15 AM"},  {id: "05:30:00", label: "05:30 AM"},  {id: "05:45:00", label: "05:45 AM"},
                                {id: "06:00:00", label: "06:00 AM"},  {id: "06:15:00", label: "06:15 AM"},  {id: "06:30:00", label: "06:30 AM"},  {id: "06:45:00", label: "06:45 AM"},
                                {id: "07:00:00", label: "07:00 AM"},  {id: "07:15:00", label: "07:15 AM"},  {id: "07:30:00", label: "07:30 AM"},  {id: "07:45:00", label: "07:45 AM"},
                                {id: "08:00:00", label: "08:00 AM"},  {id: "08:15:00", label: "08:15 AM"},  {id: "08:30:00", label: "08:30 AM"},  {id: "08:45:00", label: "08:45 AM"},
                                {id: "09:00:00", label: "09:00 AM"},  {id: "09:15:00", label: "09:15 AM"},  {id: "09:30:00", label: "09:30 AM"},  {id: "09:45:00", label: "09:45 AM"},
                                {id: "10:00:00", label: "10:00 AM"},  {id: "10:15:00", label: "10:15 AM"},  {id: "10:30:00", label: "10:30 AM"},  {id: "10:45:00", label: "10:45 AM"},
                                {id: "11:00:00", label: "11:00 AM"},  {id: "11:15:00", label: "11:15 AM"},  {id: "11:30:00", label: "11:30 AM"},  {id: "11:45:00", label: "11:45 AM"},
                                {id: "12:00:00", label: "12:00 PM"},  {id: "12:15:00", label: "12:15 PM"},  {id: "12:30:00", label: "12:30 PM"},  {id: "12:45:00", label: "12:45 PM"},
                                {id: "13:00:00", label: "01:00 PM"},  {id: "13:15:00", label: "01:15 PM"},  {id: "13:30:00", label: "01:30 PM"},  {id: "13:45:00", label: "01:45 PM"},
                                {id: "14:00:00", label: "02:00 PM"},  {id: "14:15:00", label: "02:15 PM"},  {id: "14:30:00", label: "02:30 PM"},  {id: "14:45:00", label: "02:45 PM"},
                                {id: "15:00:00", label: "03:00 PM"},  {id: "15:15:00", label: "03:15 PM"},  {id: "15:30:00", label: "03:30 PM"},  {id: "15:45:00", label: "03:45 PM"},
                                {id: "16:00:00", label: "04:00 PM"},  {id: "16:15:00", label: "04:15 PM"},  {id: "16:30:00", label: "04:30 PM"},  {id: "16:45:00", label: "04:45 PM"},
                                {id: "17:00:00", label: "05:00 PM"},  {id: "17:15:00", label: "05:15 PM"},  {id: "17:30:00", label: "05:30 PM"},  {id: "17:45:00", label: "05:45 PM"},
                                {id: "18:00:00", label: "06:00 PM"},  {id: "18:15:00", label: "06:15 PM"},  {id: "18:30:00", label: "06:30 PM"},  {id: "18:45:00", label: "06:45 PM"},
                                {id: "19:00:00", label: "07:00 PM"},  {id: "19:15:00", label: "07:15 PM"},  {id: "19:30:00", label: "07:30 PM"},  {id: "19:45:00", label: "07:45 PM"},
                                {id: "20:00:00", label: "08:00 PM"},  {id: "20:15:00", label: "08:15 PM"},  {id: "20:30:00", label: "08:30 PM"},  {id: "20:45:00", label: "08:45 PM"},
                                {id: "21:00:00", label: "09:00 PM"},  {id: "21:15:00", label: "09:15 PM"},  {id: "21:30:00", label: "09:30 PM"},  {id: "21:45:00", label: "09:45 PM"},
                                {id: "22:00:00", label: "10:00 PM"},  {id: "22:15:00", label: "10:15 PM"},  {id: "22:30:00", label: "10:30 PM"},  {id: "22:45:00", label: "10:45 PM"},
                                {id: "23:00:00", label: "11:00 PM"},  {id: "23:15:00", label: "11:15 PM"},  {id: "23:30:00", label: "11:30 PM"},  {id: "23:45:00", label: "11:45 PM"}];
                
            },            
            weekdays: function () {
                return [{id: 0, day: 'SUN', day_name: 'Sunday'}, {id: 1, day: 'MON', day_name: 'Monday'}, {id: 2, day: 'TUE', day_name: 'Tuesday'}, {id: 3, day: 'WED', day_name: 'Wednesday'}, {id: 4, day: 'THU', day_name: 'Thursday'}, {id: 5, day: 'FRI', day_name: 'Friday'}, {id: 6, day: 'SAT', day_name: 'Saturday'}];
            },
            cardYears: function () {
                var d = new Date();
                var i=0,yearList=[],yearCode,obj;
                var year = d.getFullYear();
                while( i<10 ){
                    yearCode = year.toString().substr(-2);
                    obj = {year: year.toString(), code: yearCode.toString()}
                    yearList.push(obj);
                    year += 1;
                    i++;
                }
                return yearList;
            },
            alphabets: function () {
                return ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'];
            },
            languages: function () {     
                return ['Arabic','Chinese','French','English','German','Hindi','Japanese','Portugese','Spanish','Other'];
            },

            relations: function () {     
                return ['Father','Mother','Brother','Sister','Son','Daughter','Other'];
            },
            countryCode: function(){
                return [ [ "Afghanistan (‫افغانستان‬‎)", "af", "93" ], [ "Albania (Shqipëri)", "al", "355" ], [ "Algeria (‫الجزائر‬‎)", "dz", "213" ], [ "American Samoa", "as", "1684" ], [ "Andorra", "ad", "376" ], [ "Angola", "ao", "244" ], [ "Anguilla", "ai", "1264" ], [ "Antigua and Barbuda", "ag", "1268" ], [ "Argentina", "ar", "54" ], [ "Armenia (Հայաստան)", "am", "374" ], [ "Aruba", "aw", "297" ], [ "Australia", "au", "61", 0 ], [ "Austria (Österreich)", "at", "43" ], [ "Azerbaijan (Azərbaycan)", "az", "994" ], [ "Bahamas", "bs", "1242" ], [ "Bahrain (‫البحرين‬‎)", "bh", "973" ], [ "Bangladesh (বাংলাদেশ)", "bd", "880" ], [ "Barbados", "bb", "1246" ], [ "Belarus (Беларусь)", "by", "375" ], [ "Belgium (België)", "be", "32" ], [ "Belize", "bz", "501" ], [ "Benin (Bénin)", "bj", "229" ], [ "Bermuda", "bm", "1441" ], [ "Bhutan (འབྲུག)", "bt", "975" ], [ "Bolivia", "bo", "591" ], [ "Bosnia and Herzegovina (Босна и Херцеговина)", "ba", "387" ], [ "Botswana", "bw", "267" ], [ "Brazil (Brasil)", "br", "55" ], [ "British Indian Ocean Territory", "io", "246" ], [ "British Virgin Islands", "vg", "1284" ], [ "Brunei", "bn", "673" ], [ "Bulgaria (България)", "bg", "359" ], [ "Burkina Faso", "bf", "226" ], [ "Burundi (Uburundi)", "bi", "257" ], [ "Cambodia (កម្ពុជា)", "kh", "855" ], [ "Cameroon (Cameroun)", "cm", "237" ], [ "Canada", "ca", "1", 1, [ "204", "226", "236", "249", "250", "289", "306", "343", "365", "387", "403", "416", "418", "431", "437", "438", "450", "506", "514", "519", "548", "579", "581", "587", "604", "613", "639", "647", "672", "705", "709", "742", "778", "780", "782", "807", "819", "825", "867", "873", "902", "905" ] ], [ "Cape Verde (Kabu Verdi)", "cv", "238" ], [ "Caribbean Netherlands", "bq", "599", 1 ], [ "Cayman Islands", "ky", "1345" ], [ "Central African Republic (République centrafricaine)", "cf", "236" ], [ "Chad (Tchad)", "td", "235" ], [ "Chile", "cl", "56" ], [ "China (中国)", "cn", "86" ], [ "Christmas Island", "cx", "61", 2 ], [ "Cocos (Keeling) Islands", "cc", "61", 1 ], [ "Colombia", "co", "57" ], [ "Comoros (‫جزر القمر‬‎)", "km", "269" ], [ "Congo (DRC) (Jamhuri ya Kidemokrasia ya Kongo)", "cd", "243" ], [ "Congo (Republic) (Congo-Brazzaville)", "cg", "242" ], [ "Cook Islands", "ck", "682" ], [ "Costa Rica", "cr", "506" ], [ "Côte d’Ivoire", "ci", "225" ], [ "Croatia (Hrvatska)", "hr", "385" ], [ "Cuba", "cu", "53" ], [ "Curaçao", "cw", "599", 0 ], [ "Cyprus (Κύπρος)", "cy", "357" ], [ "Czech Republic (Česká republika)", "cz", "420" ], [ "Denmark (Danmark)", "dk", "45" ], [ "Djibouti", "dj", "253" ], [ "Dominica", "dm", "1767" ], [ "Dominican Republic (República Dominicana)", "do", "1", 2, [ "809", "829", "849" ] ], [ "Ecuador", "ec", "593" ], [ "Egypt (‫مصر‬‎)", "eg", "20" ], [ "El Salvador", "sv", "503" ], [ "Equatorial Guinea (Guinea Ecuatorial)", "gq", "240" ], [ "Eritrea", "er", "291" ], [ "Estonia (Eesti)", "ee", "372" ], [ "Ethiopia", "et", "251" ], [ "Falkland Islands (Islas Malvinas)", "fk", "500" ], [ "Faroe Islands (Føroyar)", "fo", "298" ], [ "Fiji", "fj", "679" ], [ "Finland (Suomi)", "fi", "358", 0 ], [ "France", "fr", "33" ], [ "French Guiana (Guyane française)", "gf", "594" ], [ "French Polynesia (Polynésie française)", "pf", "689" ], [ "Gabon", "ga", "241" ], [ "Gambia", "gm", "220" ], [ "Georgia (საქართველო)", "ge", "995" ], [ "Germany (Deutschland)", "de", "49" ], [ "Ghana (Gaana)", "gh", "233" ], [ "Gibraltar", "gi", "350" ], [ "Greece (Ελλάδα)", "gr", "30" ], [ "Greenland (Kalaallit Nunaat)", "gl", "299" ], [ "Grenada", "gd", "1473" ], [ "Guadeloupe", "gp", "590", 0 ], [ "Guam", "gu", "1671" ], [ "Guatemala", "gt", "502" ], [ "Guernsey", "gg", "44", 1 ], [ "Guinea (Guinée)", "gn", "224" ], [ "Guinea-Bissau (Guiné Bissau)", "gw", "245" ], [ "Guyana", "gy", "592" ], [ "Haiti", "ht", "509" ], [ "Honduras", "hn", "504" ], [ "Hong Kong (香港)", "hk", "852" ], [ "Hungary (Magyarország)", "hu", "36" ], [ "Iceland (Ísland)", "is", "354" ], [ "India (भारत)", "in", "91" ], [ "Indonesia", "id", "62" ], [ "Iran (‫ایران‬‎)", "ir", "98" ], [ "Iraq (‫العراق‬‎)", "iq", "964" ], [ "Ireland", "ie", "353" ], [ "Isle of Man", "im", "44", 2 ], [ "Israel (‫ישראל‬‎)", "il", "972" ], [ "Italy (Italia)", "it", "39", 0 ], [ "Jamaica", "jm", "1876" ], [ "Japan (日本)", "jp", "81" ], [ "Jersey", "je", "44", 3 ], [ "Jordan (‫الأردن‬‎)", "jo", "962" ], [ "Kazakhstan (Казахстан)", "kz", "7", 1 ], [ "Kenya", "ke", "254" ], [ "Kiribati", "ki", "686" ], [ "Kosovo", "xk", "383" ], [ "Kuwait (‫الكويت‬‎)", "kw", "965" ], [ "Kyrgyzstan (Кыргызстан)", "kg", "996" ], [ "Laos (ລາວ)", "la", "856" ], [ "Latvia (Latvija)", "lv", "371" ], [ "Lebanon (‫لبنان‬‎)", "lb", "961" ], [ "Lesotho", "ls", "266" ], [ "Liberia", "lr", "231" ], [ "Libya (‫ليبيا‬‎)", "ly", "218" ], [ "Liechtenstein", "li", "423" ], [ "Lithuania (Lietuva)", "lt", "370" ], [ "Luxembourg", "lu", "352" ], [ "Macau (澳門)", "mo", "853" ], [ "Macedonia (FYROM) (Македонија)", "mk", "389" ], [ "Madagascar (Madagasikara)", "mg", "261" ], [ "Malawi", "mw", "265" ], [ "Malaysia", "my", "60" ], [ "Maldives", "mv", "960" ], [ "Mali", "ml", "223" ], [ "Malta", "mt", "356" ], [ "Marshall Islands", "mh", "692" ], [ "Martinique", "mq", "596" ], [ "Mauritania (‫موريتانيا‬‎)", "mr", "222" ], [ "Mauritius (Moris)", "mu", "230" ], [ "Mayotte", "yt", "262", 1 ], [ "Mexico (México)", "mx", "52" ], [ "Micronesia", "fm", "691" ], [ "Moldova (Republica Moldova)", "md", "373" ], [ "Monaco", "mc", "377" ], [ "Mongolia (Монгол)", "mn", "976" ], [ "Montenegro (Crna Gora)", "me", "382" ], [ "Montserrat", "ms", "1664" ], [ "Morocco (‫المغرب‬‎)", "ma", "212", 0 ], [ "Mozambique (Moçambique)", "mz", "258" ], [ "Myanmar (Burma) (မြန်မာ)", "mm", "95" ], [ "Namibia (Namibië)", "na", "264" ], [ "Nauru", "nr", "674" ], [ "Nepal (नेपाल)", "np", "977" ], [ "Netherlands (Nederland)", "nl", "31" ], [ "New Caledonia (Nouvelle-Calédonie)", "nc", "687" ], [ "New Zealand", "nz", "64" ], [ "Nicaragua", "ni", "505" ], [ "Niger (Nijar)", "ne", "227" ], [ "Nigeria", "ng", "234" ], [ "Niue", "nu", "683" ], [ "Norfolk Island", "nf", "672" ], [ "North Korea (조선 민주주의 인민 공화국)", "kp", "850" ], [ "Northern Mariana Islands", "mp", "1670" ], [ "Norway (Norge)", "no", "47", 0 ], [ "Oman (‫عُمان‬‎)", "om", "968" ], [ "Pakistan (‫پاکستان‬‎)", "pk", "92" ], [ "Palau", "pw", "680" ], [ "Palestine (‫فلسطين‬‎)", "ps", "970" ], [ "Panama (Panamá)", "pa", "507" ], [ "Papua New Guinea", "pg", "675" ], [ "Paraguay", "py", "595" ], [ "Peru (Perú)", "pe", "51" ], [ "Philippines", "ph", "63" ], [ "Poland (Polska)", "pl", "48" ], [ "Portugal", "pt", "351" ], [ "Puerto Rico", "pr", "1", 3, [ "787", "939" ] ], [ "Qatar (‫قطر‬‎)", "qa", "974" ], [ "Réunion (La Réunion)", "re", "262", 0 ], [ "Romania (România)", "ro", "40" ], [ "Russia (Россия)", "ru", "7", 0 ], [ "Rwanda", "rw", "250" ], [ "Saint Barthélemy (Saint-Barthélemy)", "bl", "590", 1 ], [ "Saint Helena", "sh", "290" ], [ "Saint Kitts and Nevis", "kn", "1869" ], [ "Saint Lucia", "lc", "1758" ], [ "Saint Martin (Saint-Martin (partie française))", "mf", "590", 2 ], [ "Saint Pierre and Miquelon (Saint-Pierre-et-Miquelon)", "pm", "508" ], [ "Saint Vincent and the Grenadines", "vc", "1784" ], [ "Samoa", "ws", "685" ], [ "San Marino", "sm", "378" ], [ "São Tomé and Príncipe (São Tomé e Príncipe)", "st", "239" ], [ "Saudi Arabia (‫المملكة العربية السعودية‬‎)", "ksa", "966" ], [ "Senegal (Sénégal)", "sn", "221" ], [ "Serbia (Србија)", "rs", "381" ], [ "Seychelles", "sc", "248" ], [ "Sierra Leone", "sl", "232" ], [ "Singapore", "sg", "65" ], [ "Sint Maarten", "sx", "1721" ], [ "Slovakia (Slovensko)", "sk", "421" ], [ "Slovenia (Slovenija)", "si", "386" ], [ "Solomon Islands", "sb", "677" ], [ "Somalia (Soomaaliya)", "so", "252" ], [ "South Africa", "za", "27" ], [ "South Korea (대한민국)", "kr", "82" ], [ "South Sudan (‫جنوب السودان‬‎)", "ss", "211" ], [ "Spain (España)", "es", "34" ], [ "Sri Lanka (ශ්‍රී ලංකාව)", "lk", "94" ], [ "Sudan (‫السودان‬‎)", "sd", "249" ], [ "Suriname", "sr", "597" ], [ "Svalbard and Jan Mayen", "sj", "47", 1 ], [ "Swaziland", "sz", "268" ], [ "Sweden (Sverige)", "se", "46" ], [ "Switzerland (Schweiz)", "ch", "41" ], [ "Syria (‫سوريا‬‎)", "sy", "963" ], [ "Taiwan (台灣)", "tw", "886" ], [ "Tajikistan", "tj", "992" ], [ "Tanzania", "tz", "255" ], [ "Thailand (ไทย)", "th", "66" ], [ "Timor-Leste", "tl", "670" ], [ "Togo", "tg", "228" ], [ "Tokelau", "tk", "690" ], [ "Tonga", "to", "676" ], [ "Trinidad and Tobago", "tt", "1868" ], [ "Tunisia (‫تونس‬‎)", "tn", "216" ], [ "Turkey (Türkiye)", "tr", "90" ], [ "Turkmenistan", "tm", "993" ], [ "Turks and Caicos Islands", "tc", "1649" ], [ "Tuvalu", "tv", "688" ], [ "U.S. Virgin Islands", "vi", "1340" ], [ "Uganda", "ug", "256" ], [ "Ukraine (Україна)", "ua", "380" ], [ "United Arab Emirates (‫الإمارات العربية المتحدة‬‎)", "ae", "971" ], [ "United Kingdom", "gb", "44", 0 ], [ "United States", "us", "1", 0 ], [ "Uruguay", "uy", "598" ], [ "Uzbekistan (Oʻzbekiston)", "uz", "998" ], [ "Vanuatu", "vu", "678" ], [ "Vatican City (Città del Vaticano)", "va", "39", 1 ], [ "Venezuela", "ve", "58" ], [ "Vietnam (Việt Nam)", "vn", "84" ], [ "Wallis and Futuna", "wf", "681" ], [ "Western Sahara (‫الصحراء الغربية‬‎)", "eh", "212", 1 ], [ "Yemen (‫اليمن‬‎)", "ye", "967" ], [ "Zambia", "zm", "260" ], [ "Zimbabwe", "zw", "263" ], [ "Åland Islands", "ax", "358", 1 ] ]; 
            },
            goldenPayLocale: function (){
                return [["En", "en"],["Az","az"],["Ru","ru"]];
            },
            goldenPayCardType: function (){
                return [["Visa",'v'],["MasterCard",'m']];
            },
            siteLanguages: function (){
                return [
                    {languages:"English", abbreviation:"en", key:"ENGLISH", locale:"English"},
//                    {languages:"Azerbaijani", abbreviation:"az", key:"AZERBAIJANI", locale:"Azərbaycan"},
//                    {languages:"Russian", abbreviation:"ru", key:"RUSSIAN", locale:"Русский"},
//                    {languages:"Spanish", abbreviation:"es", key:"SPANISH", locale:"Español"},
//                    {languages:"Hindi", abbreviation:"hi", key:"HINDI", locale:"हिंदी"},
                    {languages:"Arabic", abbreviation:"ar", key:"ARABIC", locale:"عربي"}
                ];
            },
            calendarLocale: function (){
                return [
                    {
                        abbreviation: "en",
                        months: "January_February_March_April_May_June_July_August_September_October_November_December".split("_"),
                        monthsShort: "Jan_Feb_Mar_Apr_May_Jun_Jul_Aug_Sep_Oct_Nov_Dec".split("_"),
                        weekdays: "Sunday_Monday_Tuesday_Wednesday_Thursday_Friday_Saturday".split("_"),
                        weekdaysShort: "Sun_Mon_Tue_Wed_Thu_Fri_Sat".split("_"),
                        weekdaysMin: "Su_Mo_Tu_We_Th_Fr_Sa".split("_"),
                    },
                    {
                        abbreviation: "ar",                        
                        months: "January_February_March_April_May_June_July_August_September_October_November_December".split("_"),
                        monthsShort: "Jan_Feb_Mar_Apr_May_Jun_Jul_Aug_Sep_Oct_Nov_Dec".split("_"),
                        weekdays: "Sunday_Monday_Tuesday_Wednesday_Thursday_Friday_Saturday".split("_"),
                        weekdaysShort: "Sun_Mon_Tue_Wed_Thu_Fri_Sat".split("_"),
                        weekdaysMin: "Su_Mo_Tu_We_Th_Fr_Sa".split("_"),
                    },
                    {   
                        abbreviation: "az",
                        months: "Yanvar_Fevral_Mart_Aprel_May_İyun_İyul_Avqust_Sentyabr_Oktyabr_Noyabr_Dekabr".split("_"),
                        monthsShort: "Yan_Fev_Mar_Apr_May_İyn_İyl_Avq_Sen_Okt_Noy_Dek".split("_"),
                        weekdays: "Bazar_Bazar Ertəsi_Çərşənbə Axşamı_Çərşənbə_Cümə Axşamı_Cümə_Şənbə".split("_"),
                        weekdaysShort: "B._B.E._Ç.A._Ç._C.A._C._Ş.".split("_"),
                        weekdaysMin: "B._B.E._Ç.A._Ç._C.A._C._Ş.".split("_"),
                    },
                    {
                        abbreviation: "ru",
                        months: "Январь_Февраль_Март_Апрель_Май_Июнь_Июль_Август_Сентябрь_Октябрь_Ноябрь_Декабрь".split("_"),
                        monthsShort: "Янв_Фев_Мар_Апр_Май_Июн_Июл_Авг_Сен_Окт_Ноя_Дек".split("_"),
                        weekdays: "Воскресенье_Понедельник_Вторник_Среда_Четверг_Пятница_Суббота".split("_"),
                        weekdaysShort: "Вск_Пнд_Втр_Срд_Чтв_Птн_Сбт".split("_"),
                        weekdaysMin: "Вс_Пн_Вт_Ср_Чт_Пт_Сб".split("_"),
                    },
                    {
                        abbreviation: "hi",
                        months: "जनवरी_फ़रवरी_मार्च_अप्रैल_मई_जून_जुलाई_अगस्त_सितम्बर_अक्टूबर_नवम्बर_दिसम्बर".split("_"),
                        monthsShort: "जन_फर_मार्च_अप्रेल_मई_जून_जूलाई_अग_सित_अक्ट_नव_दि".split("_"),
                        weekdays: "रविवार_सोमवार_मंगलवार_बुधवार_गुरूवार_शुक्रवार_शनिवार".split("_"),
                        weekdaysShort: "रवि_सोम_मंगल_बुध_गुरू_शुक्र_शनि".split("_"),
                        weekdaysMin: "र_सो_मं_बु_गु_शु_श".split("_"),
                    }
                ];
            },
            
            month: function (){
                return ["January", "February", "March", "April", "May", "June","July", "August", "September", "October", "November", "December"];
            },

            datePickerLocals :  function(lang){

                function getDecimals(n) {
                  n = n + '';
                  var i = n.indexOf('.');
                  return (i == -1) ? 0 : n.length - i - 1;
                }

                function getVF(n, opt_precision) {
                  var v = opt_precision;

                  if (undefined === v) {
                    v = Math.min(getDecimals(n), 3);
                  }

                  var base = Math.pow(10, v);
                  var f = ((n * base) | 0) % base;
                  return {v: v, f: f};
                }

                var locale = {
                    en:{
                        "DATETIME_FORMATS": {
                            "AMPMS": [
                              "AM",
                              "PM"
                            ],
                            "DAY": [
                              "Sunday",
                              "Monday",
                              "Tuesday",
                              "Wednesday",
                              "Thursday",
                              "Friday",
                              "Saturday"
                            ],
                            "ERANAMES": [
                              "Before Christ",
                              "Anno Domini"
                            ],
                            "ERAS": [
                              "BC",
                              "AD"
                            ],
                            "FIRSTDAYOFWEEK": 6,
                            "MONTH": [
                              "January",
                              "February",
                              "March",
                              "April",
                              "May",
                              "June",
                              "July",
                              "August",
                              "September",
                              "October",
                              "November",
                              "December"
                            ],
                            "SHORTDAY": [
                              "Sun",
                              "Mon",
                              "Tue",
                              "Wed",
                              "Thu",
                              "Fri",
                              "Sat"
                            ],
                            "SHORTMONTH": [
                              "Jan",
                              "Feb",
                              "Mar",
                              "Apr",
                              "May",
                              "Jun",
                              "Jul",
                              "Aug",
                              "Sep",
                              "Oct",
                              "Nov",
                              "Dec"
                            ],
                            "STANDALONEMONTH": [
                              "January",
                              "February",
                              "March",
                              "April",
                              "May",
                              "June",
                              "July",
                              "August",
                              "September",
                              "October",
                              "November",
                              "December"
                            ],
                            "WEEKENDRANGE": [
                              5,
                              6
                            ],
                            "fullDate": "EEEE, MMMM d, y",
                            "longDate": "MMMM d, y",
                            "medium": "MMM d, y h:mm:ss a",
                            "mediumDate": "MMM d, y",
                            "mediumTime": "h:mm:ss a",
                            "short": "M/d/yy h:mm a",
                            "shortDate": "M/d/yy",
                            "shortTime": "h:mm a"
                        },
                        "NUMBER_FORMATS": {
                            "CURRENCY_SYM": "$",
                            "DECIMAL_SEP": ".",
                            "GROUP_SEP": ",",
                            "PATTERNS": [
                              {
                                "gSize": 3,
                                "lgSize": 3,
                                "maxFrac": 3,
                                "minFrac": 0,
                                "minInt": 1,
                                "negPre": "-",
                                "negSuf": "",
                                "posPre": "",
                                "posSuf": ""
                              },
                              {
                                "gSize": 3,
                                "lgSize": 3,
                                "maxFrac": 2,
                                "minFrac": 2,
                                "minInt": 1,
                                "negPre": "-\u00a4",
                                "negSuf": "",
                                "posPre": "\u00a4",
                                "posSuf": ""
                              }
                            ]
                        },
                        "id": "en",
                        "localeID": "en",
                        "pluralCat": function(n, opt_precision) {  var i = n | 0;  var vf = getVF(n, opt_precision);  if (i == 1 && vf.v == 0) {    return PLURAL_CATEGORY.ONE;  }  return PLURAL_CATEGORY.OTHER;}
                    },
                    // ar:{
                    //     "DATETIME_FORMATS": {
                    //         "AMPMS": [
                    //           "صباحا",
                    //           "مساء"
                    //         ],
                    //         "DAY": [
                    //           "الأحد",
                    //           "يوم الاثنين",
                    //           "الثلاثاء",
                    //           "الأربعاء",
                    //           "الخميس",
                    //           "يوم الجمعة",
                    //           "يوم السبت"
                    //         ],
                    //         "ERANAMES": [
                    //           "قبل الميلاد",
                    //           "أنو دوميني"
                    //         ],
                    //         "ERAS": [
                    //           "قبل الميلاد",
                    //           "ميلادي"
                    //         ],
                    //         "FIRSTDAYOFWEEK": 6,
                    //         "MONTH": [
                    //           "كانون الثاني",
                    //           "شهر فبراير",
                    //           "مارس",
                    //           "أبريل",
                    //           "قد",
                    //           "يونيو",
                    //           "يوليو",
                    //           "أغسطس",
                    //           "سبتمبر",
                    //           "اكتوبر",
                    //           "شهر نوفمبر",
                    //           "ديسمبر"
                    //         ],
                    //         "SHORTDAY": [
                    //           "الاثنين",
                    //           "الثلاثاء",
                    //           "الأربعاء",
                    //           "الخميس",
                    //           "الجمعة",
                    //           "السبت",
                    //           "السبت                              "
                    //         ],
                    //         "SHORTMONTH": [
                    //           "يناير",
                    //           "فبراير",
                    //           "مارس",
                    //           "أبريل",
                    //           "قد",
                    //           "يونيو",
                    //           "يوليو",
                    //           "أغسطس",
                    //           "سبتمبر",
                    //           "أكتوبر",
                    //           "نوفمبر",
                    //           "ديسمبر"
                    //         ],
                    //         "STANDALONEMONTH": [
                    //           "كانون الثاني",
                    //           "شهر فبراير",
                    //           "مارس",
                    //           "أبريل",
                    //           "قد",
                    //           "يونيو",
                    //           "يوليو",
                    //           "أغسطس",
                    //           "سبتمبر",
                    //           "اكتوبر",
                    //           "شهر نوفمبر",
                    //           "ديسمبر"
                    //         ],
                    //         "WEEKENDRANGE": [
                    //           5,
                    //           6
                    //         ],
                    //         "fullDate": "EEEE, MMMM d, y",
                    //         "longDate": "MMMM d, y",
                    //         "medium": "MMM d, y h:mm:ss a",
                    //         "mediumDate": "MMM d, y",
                    //         "mediumTime": "h:mm:ss a",
                    //         "short": "M/d/yy h:mm a",
                    //         "shortDate": "M/d/yy",
                    //         "shortTime": "h:mm a"
                    //     },
                    //     "NUMBER_FORMATS": {
                    //         "CURRENCY_SYM": "$",
                    //         "DECIMAL_SEP": ".",
                    //         "GROUP_SEP": ",",
                    //         "PATTERNS": [
                    //           {
                    //             "gSize": 3,
                    //             "lgSize": 3,
                    //             "maxFrac": 3,
                    //             "minFrac": 0,
                    //             "minInt": 1,
                    //             "negPre": "-",
                    //             "negSuf": "",
                    //             "posPre": "",
                    //             "posSuf": ""
                    //           },
                    //           {
                    //             "gSize": 3,
                    //             "lgSize": 3,
                    //             "maxFrac": 2,
                    //             "minFrac": 2,
                    //             "minInt": 1,
                    //             "negPre": "-\u00a4",
                    //             "negSuf": "",
                    //             "posPre": "\u00a4",
                    //             "posSuf": ""
                    //           }
                    //         ]
                    //     },
                    //     "id": "en",
                    //     "localeID": "en",
                    //     "pluralCat": function(n, opt_precision) {  var i = n | 0;  var vf = getVF(n, opt_precision);  if (i == 1 && vf.v == 0) {    return PLURAL_CATEGORY.ONE;  }  return PLURAL_CATEGORY.OTHER;}
                    // },
                    ar:{
                      "DATETIME_FORMATS": {
                          "AMPMS": [
                            "AM",
                            "PM"
                          ],
                          "DAY": [
                            "Sunday",
                            "Monday",
                            "Tuesday",
                            "Wednesday",
                            "Thursday",
                            "Friday",
                            "Saturday"
                          ],
                          "ERANAMES": [
                            "Before Christ",
                            "Anno Domini"
                          ],
                          "ERAS": [
                            "BC",
                            "AD"
                          ],
                          "FIRSTDAYOFWEEK": 6,
                          "MONTH": [
                            "January",
                            "February",
                            "March",
                            "April",
                            "May",
                            "June",
                            "July",
                            "August",
                            "September",
                            "October",
                            "November",
                            "December"
                          ],
                          "SHORTDAY": [
                            "Sun",
                            "Mon",
                            "Tue",
                            "Wed",
                            "Thu",
                            "Fri",
                            "Sat"
                          ],
                          "SHORTMONTH": [
                            "Jan",
                            "Feb",
                            "Mar",
                            "Apr",
                            "May",
                            "Jun",
                            "Jul",
                            "Aug",
                            "Sep",
                            "Oct",
                            "Nov",
                            "Dec"
                          ],
                          "STANDALONEMONTH": [
                            "January",
                            "February",
                            "March",
                            "April",
                            "May",
                            "June",
                            "July",
                            "August",
                            "September",
                            "October",
                            "November",
                            "December"
                          ],
                          "WEEKENDRANGE": [
                            5,
                            6
                          ],
                          "fullDate": "EEEE, MMMM d, y",
                          "longDate": "MMMM d, y",
                          "medium": "MMM d, y h:mm:ss a",
                          "mediumDate": "MMM d, y",
                          "mediumTime": "h:mm:ss a",
                          "short": "M/d/yy h:mm a",
                          "shortDate": "M/d/yy",
                          "shortTime": "h:mm a"
                      },
                      "NUMBER_FORMATS": {
                          "CURRENCY_SYM": "$",
                          "DECIMAL_SEP": ".",
                          "GROUP_SEP": ",",
                          "PATTERNS": [
                            {
                              "gSize": 3,
                              "lgSize": 3,
                              "maxFrac": 3,
                              "minFrac": 0,
                              "minInt": 1,
                              "negPre": "-",
                              "negSuf": "",
                              "posPre": "",
                              "posSuf": ""
                            },
                            {
                              "gSize": 3,
                              "lgSize": 3,
                              "maxFrac": 2,
                              "minFrac": 2,
                              "minInt": 1,
                              "negPre": "-\u00a4",
                              "negSuf": "",
                              "posPre": "\u00a4",
                              "posSuf": ""
                            }
                          ]
                      },
                      "id": "en",
                      "localeID": "en",
                      "pluralCat": function(n, opt_precision) {  var i = n | 0;  var vf = getVF(n, opt_precision);  if (i == 1 && vf.v == 0) {    return PLURAL_CATEGORY.ONE;  }  return PLURAL_CATEGORY.OTHER;}
                  },
                    az:{
                        "DATETIME_FORMATS": {
                            "AMPMS": [
                              "AM",
                              "PM"
                            ],
                            "DAY": [
                              "bazar",
                              "bazar ert\u0259si",
                              "\u00e7\u0259r\u015f\u0259nb\u0259 ax\u015fam\u0131",
                              "\u00e7\u0259r\u015f\u0259nb\u0259",
                              "c\u00fcm\u0259 ax\u015fam\u0131",
                              "c\u00fcm\u0259",
                              "\u015f\u0259nb\u0259"
                            ],
                            "ERANAMES": [
                              "eram\u0131zdan \u0259vv\u0259l",
                              "yeni era"
                            ],
                            "ERAS": [
                              "e.\u0259.",
                              "y.e."
                            ],
                            "FIRSTDAYOFWEEK": 0,
                            "MONTH": [
                              "yanvar",
                              "fevral",
                              "mart",
                              "aprel",
                              "may",
                              "iyun",
                              "iyul",
                              "avqust",
                              "sentyabr",
                              "oktyabr",
                              "noyabr",
                              "dekabr"
                            ],
                            "SHORTDAY": [
                              "B.",
                              "B.E.",
                              "\u00c7.A.",
                              "\u00c7.",
                              "C.A.",
                              "C.",
                              "\u015e."
                            ],
                            "SHORTMONTH": [
                              "yan",
                              "fev",
                              "mar",
                              "apr",
                              "may",
                              "iyn",
                              "iyl",
                              "avq",
                              "sen",
                              "okt",
                              "noy",
                              "dek"
                            ],
                            "STANDALONEMONTH": [
                              "Yanvar",
                              "Fevral",
                              "Mart",
                              "Aprel",
                              "May",
                              "\u0130yun",
                              "\u0130yul",
                              "Avqust",
                              "Sentyabr",
                              "Oktyabr",
                              "Noyabr",
                              "Dekabr"
                            ],
                            "WEEKENDRANGE": [
                              5,
                              6
                            ],
                            "fullDate": "d MMMM y, EEEE",
                            "longDate": "d MMMM y",
                            "medium": "d MMM y HH:mm:ss",
                            "mediumDate": "d MMM y",
                            "mediumTime": "HH:mm:ss",
                            "short": "dd.MM.yy HH:mm",
                            "shortDate": "dd.MM.yy",
                            "shortTime": "HH:mm"
                        },
                        "NUMBER_FORMATS": {
                            "CURRENCY_SYM": "\u20bc",
                            "DECIMAL_SEP": ",",
                            "GROUP_SEP": ".",
                            "PATTERNS": [
                              {
                                "gSize": 3,
                                "lgSize": 3,
                                "maxFrac": 3,
                                "minFrac": 0,
                                "minInt": 1,
                                "negPre": "-",
                                "negSuf": "",
                                "posPre": "",
                                "posSuf": ""
                              },
                              {
                                "gSize": 3,
                                "lgSize": 3,
                                "maxFrac": 2,
                                "minFrac": 2,
                                "minInt": 1,
                                "negPre": "-\u00a4\u00a0",
                                "negSuf": "",
                                "posPre": "\u00a4\u00a0",
                                "posSuf": ""
                              }
                            ]
                        },
                        "id": "az",
                        "localeID": "az",
                        "pluralCat": function(n, opt_precision) {  if (n == 1) {    return PLURAL_CATEGORY.ONE;  }  return PLURAL_CATEGORY.OTHER;}
                    },
                    ru:{  
                        "DATETIME_FORMATS": {
                            "AMPMS": [
                              "\u0414\u041f",
                              "\u041f\u041f"
                            ],
                            "DAY": [
                              "\u0432\u043e\u0441\u043a\u0440\u0435\u0441\u0435\u043d\u044c\u0435",
                              "\u043f\u043e\u043d\u0435\u0434\u0435\u043b\u044c\u043d\u0438\u043a",
                              "\u0432\u0442\u043e\u0440\u043d\u0438\u043a",
                              "\u0441\u0440\u0435\u0434\u0430",
                              "\u0447\u0435\u0442\u0432\u0435\u0440\u0433",
                              "\u043f\u044f\u0442\u043d\u0438\u0446\u0430",
                              "\u0441\u0443\u0431\u0431\u043e\u0442\u0430"
                            ],
                            "ERANAMES": [
                              "\u0434\u043e \u0420\u043e\u0436\u0434\u0435\u0441\u0442\u0432\u0430 \u0425\u0440\u0438\u0441\u0442\u043e\u0432\u0430",
                              "\u043e\u0442 \u0420\u043e\u0436\u0434\u0435\u0441\u0442\u0432\u0430 \u0425\u0440\u0438\u0441\u0442\u043e\u0432\u0430"
                            ],
                            "ERAS": [
                              "\u0434\u043e \u043d. \u044d.",
                              "\u043d. \u044d."
                            ],
                            "FIRSTDAYOFWEEK": 0,
                            "MONTH": [
                              "\u044f\u043d\u0432\u0430\u0440\u044f",
                              "\u0444\u0435\u0432\u0440\u0430\u043b\u044f",
                              "\u043c\u0430\u0440\u0442\u0430",
                              "\u0430\u043f\u0440\u0435\u043b\u044f",
                              "\u043c\u0430\u044f",
                              "\u0438\u044e\u043d\u044f",
                              "\u0438\u044e\u043b\u044f",
                              "\u0430\u0432\u0433\u0443\u0441\u0442\u0430",
                              "\u0441\u0435\u043d\u0442\u044f\u0431\u0440\u044f",
                              "\u043e\u043a\u0442\u044f\u0431\u0440\u044f",
                              "\u043d\u043e\u044f\u0431\u0440\u044f",
                              "\u0434\u0435\u043a\u0430\u0431\u0440\u044f"
                            ],
                            "SHORTDAY": [
                              "\u0432\u0441",
                              "\u043f\u043d",
                              "\u0432\u0442",
                              "\u0441\u0440",
                              "\u0447\u0442",
                              "\u043f\u0442",
                              "\u0441\u0431"
                            ],
                            "SHORTMONTH": [
                              "\u044f\u043d\u0432.",
                              "\u0444\u0435\u0432\u0440.",
                              "\u043c\u0430\u0440.",
                              "\u0430\u043f\u0440.",
                              "\u043c\u0430\u044f",
                              "\u0438\u044e\u043d.",
                              "\u0438\u044e\u043b.",
                              "\u0430\u0432\u0433.",
                              "\u0441\u0435\u043d\u0442.",
                              "\u043e\u043a\u0442.",
                              "\u043d\u043e\u044f\u0431.",
                              "\u0434\u0435\u043a."
                            ],
                            "STANDALONEMONTH": [
                              "\u044f\u043d\u0432\u0430\u0440\u044c",
                              "\u0444\u0435\u0432\u0440\u0430\u043b\u044c",
                              "\u043c\u0430\u0440\u0442",
                              "\u0430\u043f\u0440\u0435\u043b\u044c",
                              "\u043c\u0430\u0439",
                              "\u0438\u044e\u043d\u044c",
                              "\u0438\u044e\u043b\u044c",
                              "\u0430\u0432\u0433\u0443\u0441\u0442",
                              "\u0441\u0435\u043d\u0442\u044f\u0431\u0440\u044c",
                              "\u043e\u043a\u0442\u044f\u0431\u0440\u044c",
                              "\u043d\u043e\u044f\u0431\u0440\u044c",
                              "\u0434\u0435\u043a\u0430\u0431\u0440\u044c"
                            ],
                            "WEEKENDRANGE": [
                              5,
                              6
                            ],
                            "fullDate": "EEEE, d MMMM y '\u0433'.",
                            "longDate": "d MMMM y '\u0433'.",
                            "medium": "d MMM y '\u0433'. H:mm:ss",
                            "mediumDate": "d MMM y '\u0433'.",
                            "mediumTime": "H:mm:ss",
                            "short": "dd.MM.y H:mm",
                            "shortDate": "dd.MM.y",
                            "shortTime": "H:mm"
                        },
                        "NUMBER_FORMATS": {
                            "CURRENCY_SYM": "\u20bd",
                            "DECIMAL_SEP": ",",
                            "GROUP_SEP": "\u00a0",
                            "PATTERNS": [
                              {
                                "gSize": 3,
                                "lgSize": 3,
                                "maxFrac": 3,
                                "minFrac": 0,
                                "minInt": 1,
                                "negPre": "-",
                                "negSuf": "",
                                "posPre": "",
                                "posSuf": ""
                              },
                              {
                                "gSize": 3,
                                "lgSize": 3,
                                "maxFrac": 2,
                                "minFrac": 2,
                                "minInt": 1,
                                "negPre": "-",
                                "negSuf": "\u00a0\u00a4",
                                "posPre": "",
                                "posSuf": "\u00a0\u00a4"
                              }
                            ]
                        },
                        "id": "ru",
                        "localeID": "ru",
                        "pluralCat": function(n, opt_precision) {  var i = n | 0;  var vf = getVF(n, opt_precision);  if (vf.v == 0 && i % 10 == 1 && i % 100 != 11) {    return PLURAL_CATEGORY.ONE;  }  if (vf.v == 0 && i % 10 >= 2 && i % 10 <= 4 && (i % 100 < 12 || i % 100 > 14)) {    return PLURAL_CATEGORY.FEW;  }  if (vf.v == 0 && i % 10 == 0 || vf.v == 0 && i % 10 >= 5 && i % 10 <= 9 || vf.v == 0 && i % 100 >= 11 && i % 100 <= 14) {    return PLURAL_CATEGORY.MANY;  }  return PLURAL_CATEGORY.OTHER;}
                    },
                    hi:{
                        "DATETIME_FORMATS": {
                            "AMPMS": [
                              "am",
                              "pm"
                            ],
                            "DAY": [
                              "\u0930\u0935\u093f\u0935\u093e\u0930",
                              "\u0938\u094b\u092e\u0935\u093e\u0930",
                              "\u092e\u0902\u0917\u0932\u0935\u093e\u0930",
                              "\u092c\u0941\u0927\u0935\u093e\u0930",
                              "\u0917\u0941\u0930\u0941\u0935\u093e\u0930",
                              "\u0936\u0941\u0915\u094d\u0930\u0935\u093e\u0930",
                              "\u0936\u0928\u093f\u0935\u093e\u0930"
                            ],
                            "ERANAMES": [
                              "\u0908\u0938\u093e-\u092a\u0942\u0930\u094d\u0935",
                              "\u0908\u0938\u0935\u0940 \u0938\u0928"
                            ],
                            "ERAS": [
                              "\u0908\u0938\u093e-\u092a\u0942\u0930\u094d\u0935",
                              "\u0908\u0938\u094d\u0935\u0940"
                            ],
                            "FIRSTDAYOFWEEK": 6,
                            "MONTH": [
                              "\u091c\u0928\u0935\u0930\u0940",
                              "\u092b\u093c\u0930\u0935\u0930\u0940",
                              "\u092e\u093e\u0930\u094d\u091a",
                              "\u0905\u092a\u094d\u0930\u0948\u0932",
                              "\u092e\u0908",
                              "\u091c\u0942\u0928",
                              "\u091c\u0941\u0932\u093e\u0908",
                              "\u0905\u0917\u0938\u094d\u0924",
                              "\u0938\u093f\u0924\u0902\u092c\u0930",
                              "\u0905\u0915\u094d\u0924\u0942\u092c\u0930",
                              "\u0928\u0935\u0902\u092c\u0930",
                              "\u0926\u093f\u0938\u0902\u092c\u0930"
                            ],
                            "SHORTDAY": [
                              "\u0930\u0935\u093f",
                              "\u0938\u094b\u092e",
                              "\u092e\u0902\u0917\u0932",
                              "\u092c\u0941\u0927",
                              "\u0917\u0941\u0930\u0941",
                              "\u0936\u0941\u0915\u094d\u0930",
                              "\u0936\u0928\u093f"
                            ],
                            "SHORTMONTH": [
                              "\u091c\u0928\u0970",
                              "\u092b\u093c\u0930\u0970",
                              "\u092e\u093e\u0930\u094d\u091a",
                              "\u0905\u092a\u094d\u0930\u0948\u0932",
                              "\u092e\u0908",
                              "\u091c\u0942\u0928",
                              "\u091c\u0941\u0932\u0970",
                              "\u0905\u0917\u0970",
                              "\u0938\u093f\u0924\u0970",
                              "\u0905\u0915\u094d\u0924\u0942\u0970",
                              "\u0928\u0935\u0970",
                              "\u0926\u093f\u0938\u0970"
                            ],
                            "STANDALONEMONTH": [
                              "\u091c\u0928\u0935\u0930\u0940",
                              "\u092b\u093c\u0930\u0935\u0930\u0940",
                              "\u092e\u093e\u0930\u094d\u091a",
                              "\u0905\u092a\u094d\u0930\u0948\u0932",
                              "\u092e\u0908",
                              "\u091c\u0942\u0928",
                              "\u091c\u0941\u0932\u093e\u0908",
                              "\u0905\u0917\u0938\u094d\u0924",
                              "\u0938\u093f\u0924\u0902\u092c\u0930",
                              "\u0905\u0915\u094d\u0924\u0942\u092c\u0930",
                              "\u0928\u0935\u0902\u092c\u0930",
                              "\u0926\u093f\u0938\u0902\u092c\u0930"
                            ],
                            "WEEKENDRANGE": [
                              6,
                              6
                            ],
                            "fullDate": "EEEE, d MMMM y",
                            "longDate": "d MMMM y",
                            "medium": "dd/MM/y h:mm:ss a",
                            "mediumDate": "dd/MM/y",
                            "mediumTime": "h:mm:ss a",
                            "short": "d/M/yy h:mm a",
                            "shortDate": "d/M/yy",
                            "shortTime": "h:mm a"
                          },
                          "NUMBER_FORMATS": {
                            "CURRENCY_SYM": "\u20b9",
                            "DECIMAL_SEP": ".",
                            "GROUP_SEP": ",",
                            "PATTERNS": [
                              {
                                "gSize": 2,
                                "lgSize": 3,
                                "maxFrac": 3,
                                "minFrac": 0,
                                "minInt": 1,
                                "negPre": "-",
                                "negSuf": "",
                                "posPre": "",
                                "posSuf": ""
                              },
                              {
                                "gSize": 2,
                                "lgSize": 3,
                                "maxFrac": 2,
                                "minFrac": 2,
                                "minInt": 1,
                                "negPre": "-\u00a4",
                                "negSuf": "",
                                "posPre": "\u00a4",
                                "posSuf": ""
                              }
                            ]
                          },
                          "id": "hi",
                          "localeID": "hi",
                          "pluralCat": function(n, opt_precision) {  var i = n | 0;  if (i == 0 || n == 1) {    return PLURAL_CATEGORY.ONE;  }  return PLURAL_CATEGORY.OTHER;}
                    },
                    es:{
                        "DATETIME_FORMATS": {
                            "AMPMS": [
                              "a. m.",
                              "p. m."
                            ],
                            "DAY": [
                              "domingo",
                              "lunes",
                              "martes",
                              "mi\u00e9rcoles",
                              "jueves",
                              "viernes",
                              "s\u00e1bado"
                            ],
                            "ERANAMES": [
                              "antes de Cristo",
                              "despu\u00e9s de Cristo"
                            ],
                            "ERAS": [
                              "a. C.",
                              "d. C."
                            ],
                            "FIRSTDAYOFWEEK": 0,
                            "MONTH": [
                              "enero",
                              "febrero",
                              "marzo",
                              "abril",
                              "mayo",
                              "junio",
                              "julio",
                              "agosto",
                              "septiembre",
                              "octubre",
                              "noviembre",
                              "diciembre"
                            ],
                            "SHORTDAY": [
                              "dom.",
                              "lun.",
                              "mar.",
                              "mi\u00e9.",
                              "jue.",
                              "vie.",
                              "s\u00e1b."
                            ],
                            "SHORTMONTH": [
                              "ene.",
                              "feb.",
                              "mar.",
                              "abr.",
                              "may.",
                              "jun.",
                              "jul.",
                              "ago.",
                              "sept.",
                              "oct.",
                              "nov.",
                              "dic."
                            ],
                            "STANDALONEMONTH": [
                              "enero",
                              "febrero",
                              "marzo",
                              "abril",
                              "mayo",
                              "junio",
                              "julio",
                              "agosto",
                              "septiembre",
                              "octubre",
                              "noviembre",
                              "diciembre"
                            ],
                            "WEEKENDRANGE": [
                              5,
                              6
                            ],
                            "fullDate": "EEEE, d 'de' MMMM 'de' y",
                            "longDate": "d 'de' MMMM 'de' y",
                            "medium": "d MMM y H:mm:ss",
                            "mediumDate": "d MMM y",
                            "mediumTime": "H:mm:ss",
                            "short": "d/M/yy H:mm",
                            "shortDate": "d/M/yy",
                            "shortTime": "H:mm"
                        },
                        "NUMBER_FORMATS": {
                            "CURRENCY_SYM": "\u20ac",
                            "DECIMAL_SEP": ",",
                            "GROUP_SEP": ".",
                            "PATTERNS": [
                              {
                                "gSize": 3,
                                "lgSize": 3,
                                "maxFrac": 3,
                                "minFrac": 0,
                                "minInt": 1,
                                "negPre": "-",
                                "negSuf": "",
                                "posPre": "",
                                "posSuf": ""
                              },
                              {
                                "gSize": 3,
                                "lgSize": 3,
                                "maxFrac": 2,
                                "minFrac": 2,
                                "minInt": 1,
                                "negPre": "-",
                                "negSuf": "\u00a0\u00a4",
                                "posPre": "",
                                "posSuf": "\u00a0\u00a4"
                              }
                            ]
                        },
                        "id": "es",
                        "localeID": "es",
                        "pluralCat": function(n, opt_precision) {  if (n == 1) {    return PLURAL_CATEGORY.ONE;  }  return PLURAL_CATEGORY.OTHER;}
                        }
                }


                return locale[lang]?locale[lang]:locale['en'];
            },
            drugsDoses: function () {
                        return [{'unit':'Kilogram',symbol:'kg'},{'unit':'Gram',symbol:'g'},{'unit':'Milligram',symbol:'mg'},
                            {'unit':'Microgram',symbol:'ug'},
                            {'unit':'Liter',symbol:'L'},
                            {'unit':'Milliliter',symbol:'ml'},
                            {'unit':'Cubic Centimetre',symbol:'cc'},
                            {'unit':'Mole',symbol:'mol'},
                            {'unit':'Millimole',symbol:'mmol'},
                            {'unit':'Drop',symbol:'gtt'},
                            {'unit':'International units',symbol:'IU'},
                            {'unit':'Units',symbol:'U'},
                            {'unit':'Microliter',symbol:'UL'},
                            {'unit':'Milliliter/Hour',symbol:'ml/hr'},
                            {'unit':'Cubic Centimetre/hr',symbol:'cc/hr'},
                            {'unit':'Tablespoon',symbol:'tbsp'},
                            {'unit':'Fluid Ounce',symbol:'fl oz'},
                            {'unit':'Milligram/Kilogram',symbol:'mg/kg'},
                            {'unit':'milliter/Kilogram',symbol:'ml/kg'},
                            {'unit':'Puffs',symbol:'puffs'},
                            {'unit':'Other',symbol:'other'},
                ];
            },
            drugsForm: function () {
                        return [{'unit':'Each',symbol:'EA'},
                            {'unit':'tablet',symbol:'tab'},
                            {'unit':'capsule',symbol:'cap'},                            
                            {'unit':'Supposatory',symbol:'supp'},                            
                            {'unit':'Packet',symbol:'packet'},                            
                            {'unit':'Pen Needle',symbol:'pen needle'},                            
                            {'unit':'Milliliter',symbol:'ml'},                            
                            {'unit':'Inhaler',symbol:'inhaler'},                            
                            {'unit':'Other',symbol:'other'},                            
                ];
            },
            drugsRoute: function () {
                        return [
                            {label:'Oral','value':'oral'},
                            {label:'Intravenous','value':'intravenous'},
                            {label:'Intramuscular','value':'intramuscular'},
                            {label:'Rectal','value':'rectal'},
                            {label:'Ear','value':'ear'},
                            {label:'Nose','value':'nose'},
                            {label:'Eye','value':'eye'},
                            {label:'Topical','value':'topical'},
                            {label:'G-Tube','value':'g-tube'},
                            {label:'Inhalation','value':'inhalation'},
                            {label:'Nasal','value':'nasal'},
                            {label:'Nebulizer','value':'nebulizer'},
                            {label:'Vaginal','value':'vaginal'},
                            {label:'J-Tube','value':'j-tube'},
                            {label:'Subcutaneous','value':'subcutaneous'},
                            {label:'Intra-arterial','value':'intra-arterial'},
                            {label:'Oral-Swish and spit','value':'oral-Swish and spit'},
                            {label:'Oral-Swish and swallow','value':'oral-Swish and swallow'},
                            {label:'Other','value':'other'},
                            
                ];
            },
            
        };
    });
})();


          