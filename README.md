<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <meta name="description" content="Latest updates and statistic charts">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="_token" content="{{ csrf_token() }}">
        <meta name="base-url" content="{{ url('/') }}">
        
        <script>
            var base_url = "{{ url('/') }}/";
        </script>

        <script>
            function myFunction() {
                location.replace("public");
            }
        </script>
    </head>
    <body onload="myFunction()" style="text-align: center;">
        
        <hr>
        <h2># MFIS</h2>
        <p> Milk Feeding Information System <br/><br/>

            ### Authors <br/>
            * Kevin <br/>
            * Carl <br/><br/>

            ### Owners<br/>
            * Kevin <br/>
            * Carl <br/><br/>

            ### Contributors<br/>
            * Kevin <br/>
            * Carl <br/><br/>


            ### Demo Site<br/>

            http://www.msqis.com
        </p>
    </body>
</html>
