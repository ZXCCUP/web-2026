PROGRAM WorkWithQueryString(INPUT, OUTPUT);
USES
  DOS;

FUNCTION GetQueryStringParameter(Key: STRING): STRING;
VAR
  QS, KeyAndEquals: STRING;
  Position1, Position2: INTEGER;
BEGIN
  QS := GetEnv('QUERY_STRING');
  KeyAndEquals := Key + '=';
  Position1 := Pos(KeyAndEquals, QS);
  IF Position1 > 0
  THEN
    BEGIN
      Delete(QS, 1, Position1 + Length(KeyAndEquals) - 1);
      Position2 := Pos('&', QS);
      IF Position2 > 0
      THEN
        GetQueryStringParameter := Copy(QS, 1, Position2 - 1)
      ELSE
        GetQueryStringParameter := QS;
    END
  ELSE
    GetQueryStringParameter := '';
END;

BEGIN
  WRITELN('Content-Type: text/plain');
  WRITELN;
  WRITELN('First Name: ', GetQueryStringParameter('first_name'));
  WRITELN('Last Name: ', GetQueryStringParameter('last_name'));
  WRITELN('Age: ', GetQueryStringParameter('age'))
END.
