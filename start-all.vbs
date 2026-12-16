Option Explicit

Dim shell, scriptDir, ps1, cmd, rc

scriptDir = Left(WScript.ScriptFullName, InStrRev(WScript.ScriptFullName, "\"))
ps1 = scriptDir & "tool\dev-launcher\dev-manager.ps1"

Set shell = CreateObject("WScript.Shell")
cmd = """powershell.exe"" -NoProfile -ExecutionPolicy Bypass -WindowStyle Hidden -File """ & ps1 & """ -Gui"

rc = shell.Run(cmd, 0, True)
If rc <> 0 Then
    MsgBox "RskyCMS launcher failed to start (exit code " & rc & ")." & vbCrLf & _
           "Check: tool\dev-launcher\dev-manager.ps1", 16, "RskyCMS"
End If
