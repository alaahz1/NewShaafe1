    (function() {
        'use strict';

        module.exports = function(grunt) {
            grunt.initConfig({
                //pkg: grunt.file.readJSON('package.json'),
                apidoc: {
                    mypp: {
                        src: "api-data",
                        dest: "api-doc/",
                        options: {
                            debug: true,
                        }
                    }
                }
            });
            grunt.loadTasks('tasks');
            grunt.loadNpmTasks('grunt-apidoc');
            grunt.registerTask('mypp', ['apidoc']);
        }

    })();

