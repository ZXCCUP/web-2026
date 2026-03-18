PROGRAM HttpResponse(INPUT, OUTPUT);
USES
  DOS;
VAR
  QS: STRING;
  Position: INTEGER;
BEGIN
  WRITELN('Content-Type: text/plain');
  WRITELN;
  QS := GetEnv('QUERY_STRING');
  Position := Pos('name=', QS);
  IF Position > 0
  THEN
    BEGIN
      Delete(QS, 1, Position + 4);
      WRITELN('Hello dear, ', QS, '!')
    END
  ELSE
    WRITELN('Hello Anonymous!')
END.